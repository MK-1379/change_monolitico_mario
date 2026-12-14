@extends('layouts.admin')

@section('title', 'Editar categoría')

@section('content')
    <a href="{{ route('admincategorias.index') }}" class="link-light small"><i class="bi bi-arrow-left"></i> Volver a categorías</a>
    <h1 class="h3 fw-bold mt-2 mb-4">Editar categoría</h1>

    <form action="{{ route('admincategorias.update', $categoria->id) }}" method="POST" class="card shadow-sm" style="max-width: 600px">
        @csrf
        @method('PUT')

        <div class="card-body">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control @error('nombre') is-invalid @enderror" id="nombre" name="nombre"
                   value="{{ old('nombre', $categoria->nombre) }}" maxlength="255" required>
            @error('nombre')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="card-footer d-flex justify-content-end gap-2">
            <a href="{{ route('admincategorias.index') }}" class="btn btn-outline-light">Cancelar</a>
            <button type="submit" class="btn btn-primary">Guardar cambios</button>
        </div>
    </form>
@endsection
