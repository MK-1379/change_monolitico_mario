@extends('layouts.admin')

@section('title', 'Peticiones')

@section('content')
    <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
        <h1 class="h3 fw-bold mb-0 me-auto">Peticiones</h1>
        <a href="{{ route('adminpeticiones.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nueva</a>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">Foto</th>
                        <th scope="col">Id</th>
                        <th scope="col">Título</th>
                        <th scope="col">Autor</th>
                        <th scope="col">Categoría</th>
                        <th scope="col">Firmantes</th>
                        <th scope="col">Estado</th>
                        <th scope="col" class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($peticiones as $peticion)
                        <tr>
                            <td>
                                @if ($peticion->files->isNotEmpty())
                                    <img src="{{ asset('storage/' . $peticion->files->first()->file_path) }}" class="admin-miniatura rounded-circle" alt="">
                                @else
                                    <span class="admin-miniatura rounded-circle bg-secondary d-inline-block"></span>
                                @endif
                            </td>
                            <td>{{ $peticion->id }}</td>
                            <td class="fw-semibold">{{ $peticion->titulo }}</td>
                            <td>{{ $peticion->user?->name }}</td>
                            <td>{{ $peticion->categoria?->nombre }}</td>
                            <td>{{ $peticion->firmantes }}</td>
                            <td>
                                @if ($peticion->estado == 'aceptada')
                                    <span class="badge text-bg-success">Aceptada</span>
                                @else
                                    <span class="badge text-bg-warning">Pendiente</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-end gap-1">
                                    <a href="{{ route('adminpeticiones.show', $peticion->id) }}" class="btn btn-sm btn-outline-light" title="Ver"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('adminpeticiones.edit', $peticion->id) }}" class="btn btn-sm btn-outline-primary" title="Editar"><i class="bi bi-pencil"></i></a>
                                    {{-- Cambia entre aceptada y pendiente --}}
                                    <form action="{{ route('adminpeticiones.estado', $peticion->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-sm {{ $peticion->estado == 'aceptada' ? 'btn-outline-warning' : 'btn-outline-success' }}"
                                            title="{{ $peticion->estado == 'aceptada' ? 'Pasar a pendiente' : 'Aceptar' }}">
                                            <i class="bi {{ $peticion->estado == 'aceptada' ? 'bi-hourglass-split' : 'bi-check-lg' }}"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('adminpeticiones.delete', $peticion->id) }}" method="POST"
                                          onsubmit="return confirm('¿Seguro que quieres eliminar esta petición?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-body-secondary py-4">Todavía no hay peticiones.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $peticiones->links() }}
    </div>
@endsection
