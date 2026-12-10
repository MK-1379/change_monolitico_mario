@php
    use Illuminate\Support\Facades\Auth;
@endphp
<!doctype html>
<html lang="es" data-bs-theme="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Panel de administración') · Change.org</title>
    <link rel="icon" href="{{ asset('img/favicon.svg') }}?v=2" type="image/svg+xml">
    <link href="https://fonts.googleapis.com/css2?family=Commissioner:wght@400;600;700&amp;display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
</head>

<body>
    <div class="d-lg-flex min-vh-100">
        {{-- Menú lateral --}}
        <aside class="admin-sidebar d-flex flex-column p-3">
            <a href="{{ route('admin.home') }}" class="admin-logo text-center text-decoration-none fs-3 py-2 mb-3">change.org</a>

            <div class="d-flex align-items-center gap-2 border border-light-subtle rounded-3 p-2 mb-4">
                <i class="bi bi-person-circle fs-4"></i>
                <div class="lh-sm">
                    <span class="fw-bold d-block">{{ Auth::user()->name }}</span>
                    <span class="small opacity-75">Administrador</span>
                </div>
            </div>

            <p class="small text-uppercase opacity-75 fw-semibold border-bottom border-light-subtle pb-2 mb-2">Menú principal</p>
            <nav class="nav flex-column gap-1 mb-4">
                <a class="nav-link admin-link {{ request()->routeIs('admin.home', 'adminpeticiones.*') ? 'active' : '' }}"
                   href="{{ route('adminpeticiones.index') }}"><i class="bi bi-megaphone me-2"></i>Peticiones</a>
                <a class="nav-link admin-link {{ request()->routeIs('admincategorias.*') ? 'active' : '' }}"
                   href="{{ route('admincategorias.index') }}"><i class="bi bi-tags me-2"></i>Categorías</a>
                <a class="nav-link admin-link {{ request()->routeIs('adminusers.*') ? 'active' : '' }}"
                   href="{{ route('adminusers.index') }}"><i class="bi bi-people me-2"></i>Usuarios</a>
            </nav>

            <div class="mt-auto d-flex flex-column gap-2">
                <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm"><i class="bi bi-box-arrow-up-right"></i> Ver la web</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-light btn-sm w-100"><i class="bi bi-box-arrow-right"></i> Logout</button>
                </form>
            </div>
        </aside>

        {{-- Contenido de cada página --}}
        <main class="flex-grow-1 p-4 p-lg-5 bg-body-tertiary">
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            @endif
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>
