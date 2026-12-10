<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminUsersController extends Controller
{
    public function index(Request $request)
    {
        try {
            $users = User::withCount(['peticiones', 'firmas'])->orderBy('name')->paginate(10);
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage());
        }

        return view('admin.users.index', compact('users'));
    }

    public function show(Request $request, $id)
    {
        try {
            $user = User::with(['peticiones', 'firmas'])->findOrFail($id);
        } catch (\Exception $exception) {
            return redirect()->route('adminusers.index')->withError('El usuario no existe.');
        }

        return view('admin.users.show', compact('user'));
    }

    public function edit(Request $request, $id)
    {
        try {
            $user = User::findOrFail($id);
        } catch (\Exception $exception) {
            return redirect()->route('adminusers.index')->withError('El usuario no existe.');
        }

        return view('admin.users.edit-add', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $id,
            'role_id' => 'required|in:1,2',
        ], [
            'required' => 'Este campo es obligatorio.',
            'email.email' => 'El email no tiene un formato válido.',
            'email.unique' => 'Ya hay otro usuario con ese email.',
            'role_id.in' => 'El rol elegido no existe.',
        ]);

        try {
            $user = User::findOrFail($id);

            if ($user->id == Auth::id() && $request->input('role_id') != 2) {
                return back()->withError('No puedes quitarte a ti mismo el rol de administrador.')->withInput();
            }

            $user->fill($request->only(['name', 'email']));
            $user->role_id = $request->input('role_id');
            $user->save();
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        return redirect()->route('adminusers.index')->with('success', 'Usuario actualizado.');
    }

    public function delete(Request $request, $id)
    {
        try {
            $user = User::findOrFail($id);

            if ($user->id == Auth::id()) {
                return back()->withError('No puedes eliminar tu propio usuario.');
            }

            if ($user->firmas()->exists()) {
                return back()->withError('No se puede eliminar a ' . $user->name . ' porque ha firmado peticiones.');
            }

            if ($user->peticiones()->exists()) {
                return back()->withError('No se puede eliminar a ' . $user->name . ' porque ha creado peticiones.');
            }

            $user->delete();
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage());
        }

        return redirect()->route('adminusers.index')->with('success', 'Usuario eliminado.');
    }
}
