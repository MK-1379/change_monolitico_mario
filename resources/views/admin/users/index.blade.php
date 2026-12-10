@extends('layouts.admin')

@section('title', 'Usuarios')

@section('content')
    <h1 class="h3 fw-bold mb-4">Usuarios</h1>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">Id</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Email</th>
                        <th scope="col">Rol</th>
                        <th scope="col">Peticiones</th>
                        <th scope="col">Firmas</th>
                        <th scope="col" class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td class="fw-semibold">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if ($user->esAdmin())
                                    <span class="badge text-bg-danger">Admin</span>
                                @else
                                    <span class="badge text-bg-secondary">Usuario</span>
                                @endif
                            </td>
                            <td>{{ $user->peticiones_count }}</td>
                            <td>{{ $user->firmas_count }}</td>
                            <td>
                                <div class="d-flex justify-content-end gap-1">
                                    <a href="{{ route('adminusers.show', $user->id) }}" class="btn btn-sm btn-outline-light" title="Ver"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('adminusers.edit', $user->id) }}" class="btn btn-sm btn-outline-primary" title="Editar"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('adminusers.delete', $user->id) }}" method="POST"
                                          onsubmit="return confirm('¿Seguro que quieres eliminar este usuario?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-body-secondary py-4">No hay usuarios.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $users->links() }}
    </div>
@endsection
