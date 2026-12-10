<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\Request;

class AdminCategoriasController extends Controller
{
    public function index(Request $request)
    {
        try {
            // withCount añade el campo peticiones_count sin cargar todas las peticiones
            $categorias = Categoria::withCount('peticiones')->orderBy('nombre')->paginate(10);
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage());
        }

        return view('admin.categorias.index', compact('categorias'));
    }

    public function show(Request $request, $id)
    {
        try {
            $categoria = Categoria::findOrFail($id);
            $peticiones = $categoria->peticiones()->orderBy('created_at', 'desc')->get();
        } catch (\Exception $exception) {
            return redirect()->route('admincategorias.index')->withError('La categoría no existe.');
        }

        return view('admin.categorias.show', compact('categoria', 'peticiones'));
    }

    public function create(Request $request)
    {
        $categoria = null;

        return view('admin.categorias.edit-add', compact('categoria'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:255|unique:categorias,nombre',
        ], $this->mensajes());

        try {
            Categoria::create($request->only('nombre'));
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        return redirect()->route('admincategorias.index')->with('success', 'Categoría creada.');
    }

    public function edit(Request $request, $id)
    {
        try {
            $categoria = Categoria::findOrFail($id);
        } catch (\Exception $exception) {
            return redirect()->route('admincategorias.index')->withError('La categoría no existe.');
        }

        return view('admin.categorias.edit-add', compact('categoria'));
    }

    public function update(Request $request, $id)
    {
        // En unique, el tercer parámetro ($id) hace que no cuente la propia categoría
        $request->validate([
            'nombre' => 'required|max:255|unique:categorias,nombre,' . $id,
        ], $this->mensajes());

        try {
            $categoria = Categoria::findOrFail($id);
            $categoria->update($request->only('nombre'));
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        return redirect()->route('admincategorias.index')->with('success', 'Categoría actualizada.');
    }

    public function delete(Request $request, $id)
    {
        try {
            $categoria = Categoria::findOrFail($id);

            // No se puede borrar una categoría que tenga peticiones: se quedarían sin categoría
            if ($categoria->peticiones()->exists()) {
                return back()->withError('No se puede eliminar la categoría "' . $categoria->nombre . '" porque tiene peticiones.');
            }

            $categoria->delete();
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage());
        }

        return redirect()->route('admincategorias.index')->with('success', 'Categoría eliminada.');
    }

    private function mensajes(): array
    {
        return [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.max' => 'El nombre no puede tener más de 255 caracteres.',
            'nombre.unique' => 'Ya existe una categoría con ese nombre.',
        ];
    }
}
