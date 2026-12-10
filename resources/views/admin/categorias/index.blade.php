@extends('layouts.admin')

@section('title', 'Categorías')

@section('content')
    <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
        <h1 class="h3 fw-bold mb-0 me-auto">Categorías</h1>
        <a href="{{ route('admincategorias.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nueva</a>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">Id</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Peticiones</th>
                        <th scope="col" class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categorias as $categoria)
                        <tr>
                            <td>{{ $categoria->id }}</td>
                            <td class="fw-semibold">{{ $categoria->nombre }}</td>
                            <td>{{ $categoria->peticiones_count }}</td>
                            <td>
                                <div class="d-flex justify-content-end gap-1">
                                    <a href="{{ route('admincategorias.show', $categoria->id) }}" class="btn btn-sm btn-outline-light" title="Ver"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('admincategorias.edit', $categoria->id) }}" class="btn btn-sm btn-outline-primary" title="Editar"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('admincategorias.delete', $categoria->id) }}" method="POST"
                                          onsubmit="return confirm('¿Seguro que quieres eliminar esta categoría?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-body-secondary py-4">Todavía no hay categorías.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $categorias->links() }}
    </div>
@endsection
