@extends('layouts.admin')

@section('title', 'Editar usuario')

@section('content')
    <a href="{{ route('adminusers.index') }}" class="link-light small"><i class="bi bi-arrow-left"></i> Volver a usuarios</a>
    <h1 class="h3 fw-bold mt-2 mb-4">Editar usuario</h1>

    <form action="{{ route('adminusers.update', $user->id) }}" method="POST" class="card shadow-sm" style="max-width: 600px">
        @csrf
        @method('PUT')

        <div class="card-body">
            <div class="mb-3">
                <label for="name" class="form-label">Nombre</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                       value="{{ old('name', $user->name) }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                       value="{{ old('email', $user->email) }}" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="role" class="form-label">Rol</label>
                <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required>
                    <option value="1" @selected(old('role', $user->role) == 1)>Usuario</option>
                    <option value="2" @selected(old('role', $user->role) == 2)>Administrador</option>
                </select>
                @error('role')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="card-footer d-flex justify-content-end gap-2">
            <a href="{{ route('adminusers.show', $user->id) }}" class="btn btn-outline-light">Cancelar</a>
            <button type="submit" class="btn btn-primary">Guardar cambios</button>
        </div>
    </form>
@endsection
