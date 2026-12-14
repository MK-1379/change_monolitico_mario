<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\File;
use App\Models\Peticione;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminPeticionesController extends Controller
{

    public function index(Request $request)
    {
        try {
            $peticiones = Peticione::with(['user', 'categoria', 'files'])
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage());
        }

        return view('admin.peticiones.index', compact('peticiones'));
    }

    public function show(Request $request, $id)
    {
        try {
            $peticion = Peticione::with(['user', 'categoria', 'files', 'firmas'])->findOrFail($id);
        } catch (\Exception $exception) {
            return redirect()->route('adminpeticiones.index')->withError('La petición no existe.');
        }

        return view('admin.peticiones.show', compact('peticion'));
    }

    public function create(Request $request)
    {
        $peticion = null;
        $categorias = Categoria::orderBy('nombre')->get();

        return view('admin.peticiones.edit-add', compact('peticion', 'categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|max:255',
            'descripcion' => 'required',
            'destinatario' => 'required',
            'categoria_id' => 'required|exists:categorias,id',
            'estado' => 'required|in:aceptada,pendiente',
            'files' => 'required|array',
            'files.*' => 'image|max:5120',
        ], [
            'required' => 'Este campo es obligatorio.',
            'titulo.max' => 'El título no puede tener más de 255 caracteres.',
            'categoria_id.exists' => 'La categoría elegida no existe.',
            'estado.in' => 'El estado tiene que ser aceptada o pendiente.',
            'files.required' => 'Tienes que subir al menos una imagen.',
            'files.*.image' => 'Todos los archivos tienen que ser imágenes.',
            'files.*.max' => 'Cada imagen puede ocupar como máximo 5 MB.',
        ]);

        try {
            $peticion = new Peticione($request->only(['titulo', 'descripcion', 'destinatario']));
            $peticion->categoria()->associate(Categoria::findOrFail($request->input('categoria_id')));
            $peticion->user()->associate(Auth::user());
            $peticion->firmantes = 0;
            $peticion->estado = $request->input('estado');
            $peticion->save();

            $this->subirArchivos($request, $peticion);
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        return redirect()->route('adminpeticiones.index')->with('success', 'Petición creada.');
    }

    public function edit(Request $request, $id)
    {
        try {
            $peticion = Peticione::with('files')->findOrFail($id);
            $categorias = Categoria::orderBy('nombre')->get();
        } catch (\Exception $exception) {
            return redirect()->route('adminpeticiones.index')->withError('La petición no existe.');
        }

        return view('admin.peticiones.edit-add', compact('peticion', 'categorias'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'titulo' => 'required|max:255',
            'descripcion' => 'required',
            'destinatario' => 'required',
            'categoria_id' => 'required|exists:categorias,id',
            'estado' => 'required|in:aceptada,pendiente',
            'files' => 'nullable|array',
            'files.*' => 'image|max:5120',
            'eliminar' => 'nullable|array',
            'eliminar.*' => 'integer',
        ], [
            'required' => 'Este campo es obligatorio.',
            'titulo.max' => 'El título no puede tener más de 255 caracteres.',
            'categoria_id.exists' => 'La categoría elegida no existe.',
            'estado.in' => 'El estado tiene que ser aceptada o pendiente.',
            'files.required' => 'Tienes que subir al menos una imagen.',
            'files.*.image' => 'Todos los archivos tienen que ser imágenes.',
            'files.*.max' => 'Cada imagen puede ocupar como máximo 5 MB.',
        ]);

        try {
            $peticion = Peticione::findOrFail($id);
            $aBorrar = $peticion->files()->whereIn('id', $request->input('eliminar', []))->get();
            $nuevas = count($request->file('files', []));

            if ($peticion->files()->count() - $aBorrar->count() + $nuevas < 1) {
                return back()->withError('La petición tiene que tener al menos una imagen.')->withInput();
            }

            $peticion->fill($request->only(['titulo', 'descripcion', 'destinatario']));
            $peticion->categoria()->associate(Categoria::findOrFail($request->input('categoria_id')));
            $peticion->estado = $request->input('estado');
            $peticion->save();

            foreach ($aBorrar as $file) {
                $this->borrarArchivo($file);
            }

            $this->subirArchivos($request, $peticion);
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        return redirect()->route('adminpeticiones.show', $id)->with('success', 'Petición actualizada.');
    }

    public function delete(Request $request, $id)
    {
        try {
            $peticion = Peticione::findOrFail($id);
            if ($peticion->firmas()->exists()) {
                return back()->withError('No se puede eliminar una petición que ya tiene firmas.');
            }
            foreach ($peticion->files as $file) {
                $this->borrarArchivo($file);
            }
            $peticion->delete();
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage());
        }

        return redirect()->route('adminpeticiones.index')->with('success', 'Petición eliminada.');
    }

    public function cambiarEstado(Request $request, $id)
    {
        try {
            $peticion = Peticione::findOrFail($id);
            $peticion->estado = $peticion->estado == 'aceptada' ? 'pendiente' : 'aceptada';
            $peticion->save();
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage());
        }

        return back()->with('success', 'La petición ahora está ' . $peticion->estado . '.');
    }

    private function subirArchivos(Request $request, Peticione $peticion): void
    {
        foreach ($request->file('files', []) as $indice => $file) {
            $filename = time() . '_' . $indice . '_' . $file->getClientOriginalName();
            $ruta = Storage::disk('public')->putFileAs('peticiones', $file, $filename);

            $fileModel = new File();
            $fileModel->peticione_id = $peticion->id;
            $fileModel->name = $filename;
            $fileModel->file_path = $ruta;
            $fileModel->save();
        }
    }

    private function borrarArchivo(File $file): void
    {
        Storage::disk('public')->delete($file->file_path);
        $file->delete();
    }
}
