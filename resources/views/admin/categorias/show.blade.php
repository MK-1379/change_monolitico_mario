@extends('layouts.admin')

@section('title', $categoria->nombre)

@section('content')
    <a href="{{ route('admincategorias.index') }}" class="link-light small"><i class="bi bi-arrow-left"></i> Volver a categorías</a>

    <div class="d-flex flex-wrap align-items-center gap-3 mt-2 mb-4">
        <h1 class="h3 fw-bold mb-0 me-auto">{{ $categoria->nombre }}</h1>
        <a href="{{ route('admincategorias.edit', $categoria->id) }}" class="btn btn-primary"><i class="bi bi-pencil"></i> Editar</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h2 class="h5 fw-bold mb-3">Peticiones de esta categoría ({{ $peticiones->count() }})</h2>
            @forelse ($peticiones as $peticion)
                <div class="d-flex align-items-center gap-2 border-bottom py-2">
                    <a href="{{ route('adminpeticiones.show', $peticion->id) }}" class="me-auto">{{ $peticion->titulo }}</a>
                    @if ($peticion->estado == 'aceptada')
                        <span class="badge text-bg-success">Aceptada</span>
                    @else
                        <span class="badge text-bg-warning">Pendiente</span>
                    @endif
                </div>
            @empty
                <p class="text-body-secondary mb-0">Esta categoría no tiene peticiones. Se puede eliminar.</p>
            @endforelse
        </div>
    </div>
@endsection
