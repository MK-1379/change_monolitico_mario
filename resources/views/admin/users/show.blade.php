@extends('layouts.admin')

@section('title', $user->name)

@section('content')
    <a href="{{ route('adminusers.index') }}" class="link-light small"><i class="bi bi-arrow-left"></i> Volver a usuarios</a>

    <div class="d-flex flex-wrap align-items-center gap-3 mt-2 mb-4">
        <h1 class="h3 fw-bold mb-0 me-auto">{{ $user->name }}</h1>
        @if ($user->esAdmin())
            <span class="badge text-bg-danger fs-6">Admin</span>
        @else
            <span class="badge text-bg-secondary fs-6">Usuario</span>
        @endif
        <a href="{{ route('adminusers.edit', $user->id) }}" class="btn btn-primary"><i class="bi bi-pencil"></i> Editar</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item"><span class="text-body-secondary">Id:</span> {{ $user->id }}</li>
                    <li class="list-group-item"><span class="text-body-secondary">Email:</span> {{ $user->email }}</li>
                    <li class="list-group-item"><span class="text-body-secondary">Registrado:</span> {{ $user->created_at?->format('d/m/Y') }}</li>
                </ul>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h2 class="h6 fw-bold">Peticiones creadas ({{ $user->peticiones->count() }})</h2>
                    @forelse ($user->peticiones as $peticion)
                        <a href="{{ route('adminpeticiones.show', $peticion->id) }}" class="d-block small">{{ $peticion->titulo }}</a>
                    @empty
                        <p class="small text-body-secondary mb-0">No ha creado peticiones.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h2 class="h6 fw-bold">Peticiones firmadas ({{ $user->firmas->count() }})</h2>
                    @forelse ($user->firmas as $peticion)
                        <a href="{{ route('adminpeticiones.show', $peticion->id) }}" class="d-block small">{{ $peticion->titulo }}</a>
                    @empty
                        <p class="small text-body-secondary mb-0">No ha firmado peticiones.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
