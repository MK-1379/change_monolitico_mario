@extends('layouts.admin')

@section('title', $peticion->titulo)

@section('content')
    <a href="{{ route('adminpeticiones.index') }}" class="link-light small"><i class="bi bi-arrow-left"></i> Volver a peticiones</a>

    <div class="d-flex flex-wrap align-items-center gap-3 mt-2 mb-4">
        <h1 class="h3 fw-bold mb-0 me-auto">{{ $peticion->titulo }}</h1>
        @if ($peticion->estado == 'aceptada')
            <span class="badge text-bg-success fs-6">Aceptada</span>
        @else
            <span class="badge text-bg-warning fs-6">Pendiente</span>
        @endif
        <a href="{{ route('adminpeticiones.edit', $peticion->id) }}" class="btn btn-primary"><i class="bi bi-pencil"></i> Editar</a>
        <a href="{{ route('peticiones.show', $peticion->id) }}" class="btn btn-outline-light"><i class="bi bi-box-arrow-up-right"></i> Ver en la web</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    @if ($peticion->files->isNotEmpty())
                        <div class="d-flex flex-wrap gap-2 mb-4">
                            @foreach ($peticion->files as $file)
                                <img src="{{ asset('storage/' . $file->file_path) }}" class="admin-foto rounded-3" alt="{{ $peticion->titulo }}">
                            @endforeach
                        </div>
                    @endif
                    <h2 class="h5 fw-bold">Descripción</h2>
                    <p class="mb-0" style="white-space: pre-line">{{ $peticion->descripcion }}</p>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm mb-4">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item"><span class="text-body-secondary">Id:</span> {{ $peticion->id }}</li>
                    <li class="list-group-item"><span class="text-body-secondary">Para:</span> {{ $peticion->destinatario }}</li>
                    <li class="list-group-item"><span class="text-body-secondary">Categoría:</span> {{ $peticion->categoria?->nombre }}</li>
                    <li class="list-group-item"><span class="text-body-secondary">Autor:</span>
                        @if ($peticion->user)
                            <a href="{{ route('adminusers.show', $peticion->user->id) }}">{{ $peticion->user->name }}</a>
                        @endif
                    </li>
                    <li class="list-group-item"><span class="text-body-secondary">Firmantes:</span> {{ $peticion->firmantes }}</li>
                    <li class="list-group-item"><span class="text-body-secondary">Creada:</span> {{ $peticion->created_at?->format('d/m/Y H:i') }}</li>
                </ul>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="h6 fw-bold">Usuarios que la han firmado ({{ $peticion->firmas->count() }})</h2>
                    @forelse ($peticion->firmas as $firmante)
                        <a href="{{ route('adminusers.show', $firmante->id) }}" class="d-block small">{{ $firmante->name }}</a>
                    @empty
                        <p class="small text-body-secondary mb-0">Nadie la ha firmado todavía.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
