@extends('layouts.admin')

@section('title', 'Nueva petición')

@section('content')
    <a href="{{ route('adminpeticiones.index') }}" class="link-light small"><i class="bi bi-arrow-left"></i> Volver a peticiones</a>
    <h1 class="h3 fw-bold mt-2 mb-4">Nueva petición</h1>

    <form action="{{ route('adminpeticiones.store') }}" method="POST" enctype="multipart/form-data" class="card shadow-sm">
        @csrf

        <div class="card-body">
            <div class="mb-3">
                <label for="titulo" class="form-label">Título</label>
                <input type="text" class="form-control @error('titulo') is-invalid @enderror" id="titulo" name="titulo"
                       value="{{ old('titulo') }}" required>
                @error('titulo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción</label>
                <textarea class="form-control @error('descripcion') is-invalid @enderror" id="descripcion" name="descripcion" rows="6" required>{{ old('descripcion') }}</textarea>
                @error('descripcion')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="destinatario" class="form-label">Destinatario</label>
                <input type="text" class="form-control @error('destinatario') is-invalid @enderror" id="destinatario" name="destinatario"
                       value="{{ old('destinatario') }}" required>
                @error('destinatario')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="categoria_id" class="form-label">Categoría</label>
                    <select class="form-select @error('categoria_id') is-invalid @enderror" id="categoria_id" name="categoria_id" required>
                        <option value="" disabled @selected(!old('categoria_id'))>Elige una categoría</option>
                        @foreach ($categorias as $categoria)
                            <option value="{{ $categoria->id }}" @selected(old('categoria_id') == $categoria->id)>{{ $categoria->nombre }}</option>
                        @endforeach
                    </select>
                    @error('categoria_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="estado" class="form-label">Estado</label>
                    <select class="form-select @error('estado') is-invalid @enderror" id="estado" name="estado" required>
                        <option value="aceptada" @selected(old('estado', 'aceptada') == 'aceptada')>Aceptada</option>
                        <option value="pendiente" @selected(old('estado') == 'pendiente')>Pendiente</option>
                    </select>
                    @error('estado')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="files" class="form-label">Imágenes</label>
                <input type="file" class="form-control @error('files') is-invalid @enderror @error('files.*') is-invalid @enderror"
                       id="files" name="files[]" accept="image/*" multiple
                       data-preview="previewImagenes" data-texto="imagen(es) seleccionada(s)" required>
                <div class="form-text">Puedes elegir varias. Máximo 5 MB cada una.</div>
                <div id="previewImagenes" class="d-flex flex-wrap gap-3 mt-3"></div>
                @error('files')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                @error('files.*')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="card-footer d-flex justify-content-end gap-2">
            <a href="{{ route('adminpeticiones.index') }}" class="btn btn-outline-light">Cancelar</a>
            <button type="submit" class="btn btn-primary">Crear petición</button>
        </div>
    </form>
@endsection
