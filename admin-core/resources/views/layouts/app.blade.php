<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Votanica') }}</title>

    <!-- Fuentes de Google -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <!-- Bootstrap 5 e iconos -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Estilos propios del panel -->
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
</head>
<body>
<div id="app">

@auth
    <div class="tablero">

        {{-- ============ MENÚ LATERAL ============ --}}
        <aside class="barra-lateral">
            <div class="marca-lateral">
                <div class="logo-aro">
                    <!-- RUTA DEL LOGO: public/img/logo.png -->
                    <img src="{{ asset('img/logo.png') }}" alt="Logo Votanica">
                </div>
                <p class="rol-admin">Admin</p>
                <small class="correo-admin">{{ Auth::user()->email }}</small>
            </div>

            <nav class="menu-lateral">
                <a href="{{ route('home') }}" class="item-menu {{ request()->routeIs('home') ? 'activo' : '' }}">
                    <i class="bi bi-grid-1x2"></i> Dashboard
                </a>
                <a href="{{ route('productos.index') }}" class="item-menu {{ request()->routeIs('productos.*') ? 'activo' : '' }}">
                    <i class="bi bi-box-seam"></i> Inventario
                </a>
            </nav>

            <div class="zona-inferior">
                <a href="http://localhost:8080/tienda" target="_blank" class="btn-tienda-lateral">
                    <i class="bi bi-shop"></i> Ver tienda <i class="bi bi-arrow-up-right"></i>
                </a>

                <div class="bloque-reponer">
                    <p class="etiqueta-lateral">Por reponer</p>
                    @forelse ($porReponer as $p)
                        <div class="reponer-item">
                            <span>{{ $p->nombre }}</span>
                            <b class="{{ $p->stock == 0 ? 'cero' : '' }}">{{ $p->stock }}</b>
                        </div>
                    @empty
                        <p class="reponer-vacio">Todo al día</p>
                    @endforelse
                    @if ($totalPorReponer > 3)
                        <a href="{{ route('productos.index') }}" class="reponer-mas">+{{ $totalPorReponer - 3 }} más</a>
                    @endif
                </div>

                <a href="{{ route('logout') }}" class="cerrar-sesion"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="bi bi-box-arrow-left"></i> Cerrar sesión
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
            </div>
        </aside>

        {{-- ============ CONTENIDO ============ --}}
        <main class="contenido">
            @yield('content')
        </main>
    </div>
@else
    {{-- Pantallas sin sesión (login y registro) --}}
    <header class="barra-invitado">
        <img src="{{ asset('img/logo.png') }}" alt="Logo Votanica">
    </header>
    <main class="py-3 position-relative">
        @yield('content')
    </main>
@endauth

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>