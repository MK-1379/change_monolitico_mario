@extends('layouts.admin')

{{-- La misma vista sirve para crear ($peticion es null) y para editar --}}
@section('title', $peticion ? 'Editar petición' : 'Nueva petición')

@section('content')
    <a href="{{ route('adminpeticiones.index') }}" class="link-light small"><i class="bi bi-arrow-left"></i> Volver a peticiones</a>
    <h1 class="h3 fw-bold mt-2 mb-4">{{ $peticion ? 'Editar petición' : 'Nueva petición' }}</h1>

    <form action="{{ $peticion ? route('adminpeticiones.update', $peticion->id) : route('adminpeticiones.store') }}"
          method="POST" enctype="multipart/form-data" class="card shadow-sm">
        @csrf
        @if ($peticion)
            @method('PUT')
        @endif

        <div class="card-body">
            <div class="mb-3">
                <label for="titulo" class="form-label">Título</label>
                <input type="text" class="form-control @error('titulo') is-invalid @enderror" id="titulo" name="titulo"
                       value="{{ old('titulo', $peticion?->titulo) }}" required>
                @error('titulo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción</label>
                <textarea class="form-control @error('descripcion') is-invalid @enderror" id="descripcion" name="descripcion" rows="6" required>{{ old('descripcion', $peticion?->descripcion) }}</textarea>
                @error('descripcion')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="destinatario" class="form-label">Destinatario</label>
                <input type="text" class="form-control @error('destinatario') is-invalid @enderror" id="destinatario" name="destinatario"
                       value="{{ old('destinatario', $peticion?->destinatario) }}" required>
                @error('destinatario')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="categoria_id" class="form-label">Categoría</label>
                    {{-- Al editar, queda seleccionada la categoría que ya tiene la petición --}}
                    <select class="form-select @error('categoria_id') is-invalid @enderror" id="categoria_id" name="categoria_id" required>
                        <option value="" disabled @selected(!old('categoria_id', $peticion?->categoria_id))>Elige una categoría</option>
                        @foreach ($categorias as $categoria)
                            <option value="{{ $categoria->id }}" @selected(old('categoria_id', $peticion?->categoria_id) == $categoria->id)>{{ $categoria->nombre }}</option>
                        @endforeach
                    </select>
                    @error('categoria_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="estado" class="form-label">Estado</label>
                    <select class="form-select @error('estado') is-invalid @enderror" id="estado" name="estado" required>
                        <option value="aceptada" @selected(old('estado', $peticion?->estado ?? 'aceptada') == 'aceptada')>Aceptada</option>
                        <option value="pendiente" @selected(old('estado', $peticion?->estado) == 'pendiente')>Pendiente</option>
                    </select>
                    @error('estado')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            @if ($peticion && $peticion->files->isNotEmpty())
                <p class="form-label mb-2">Imágenes actuales. Marca las que quieras eliminar:</p>
                <div class="d-flex flex-wrap gap-3 mb-3">
                    @foreach ($peticion->files as $file)
                        <label class="text-center" for="eliminar{{ $file->id }}">
                            <img src="{{ asset('storage/' . $file->file_path) }}" class="admin-foto rounded-3 d-block mb-1" alt="">
                            <input type="checkbox" class="form-check-input" name="eliminar[]" id="eliminar{{ $file->id }}" value="{{ $file->id }}"
                                   @checked(in_array($file->id, old('eliminar', [])))>
                            <span class="small">Eliminar</span>
                        </label>
                    @endforeach
                </div>
            @endif

            <div class="mb-3">
                <label for="files" class="form-label">{{ $peticion ? 'Añadir imágenes' : 'Imágenes' }}</label>
                <input type="file" class="form-control @error('files') is-invalid @enderror @error('files.*') is-invalid @enderror"
                       id="files" name="files[]" accept="image/*" multiple @required(!$peticion)>
                <div class="form-text">Puedes elegir varias. Máximo 5 MB cada una.</div>
                @error('files')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                @error('files.*')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="card-footer d-flex justify-content-end gap-2">
            <a href="{{ $peticion ? route('adminpeticiones.show', $peticion->id) : route('adminpeticiones.index') }}" class="btn btn-outline-light">Cancelar</a>
            <button type="submit" class="btn btn-primary">{{ $peticion ? 'Guardar cambios' : 'Crear petición' }}</button>
        </div>
    </form>
@endsection
