<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    @stack('styles')

    <title>{{ isset($title) ? $title . ' - ' . config('app.name') : config('app.name') }}</title>
</head>

<body class="bg-light d-flex flex-column min-vh-100">

    <header class="shadow-sm border-bottom sticky-top">
        <nav class="navbar navbar-expand-lg navbar-dark py-3">
            <div class="container">

                <a class="navbar-brand fw-bold"
                    href="{{ Auth::check() && Auth::user()->esAdmin() ? route('dashboard.admin') : route('publica.catalogo') }}">
                    <span>{{ config('app.name') }}</span>
                </a>

                {{-- boton para menu en celular --}}
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto gap-lg-3 align-items-lg-center">

                        @auth
                            @if (Auth::user()->esAdmin())
                                {{-- menu del admin --}}
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('dashboard.admin') ? 'active' : 'text-white-50' }}"
                                        href="{{ route('dashboard.admin') }}">
                                        Panel
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-white-50" href="{{ route('profile.edit') }}">
                                        Mi cuenta
                                    </a>
                                </li>
                            @else
                                {{-- menu del cliente --}}
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('panel.cliente') ? 'active' : 'text-white-50' }}"
                                        href="{{ route('panel.cliente') }}">
                                        Home
                                    </a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle text-white-50" href="#" role="button"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        Mi cuenta
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('show.medidas') }}">
                                                Mis medidas
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                                Mis datos
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                            @endif

                            {{-- cerrar sesion (para ambos roles) --}}
                            <li class="nav-item ms-lg-2">
                                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="nav-link text-white bg-transparent border-0">
                                        Salir
                                    </button>
                                </form>
                            </li>
                        @else
                            {{-- vista publica --}}
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('publica.catalogo') ? 'active' : 'text-white-50' }}"
                                    href="{{ route('publica.catalogo') }}">
                                    Inicio
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('login') ? 'active' : 'text-white-50' }}"
                                    href="{{ route('login') }}">
                                    Ingresar
                                </a>
                            </li>
                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('register') ? 'active' : 'text-white-50' }}"
                                        href="{{ route('register') }}">
                                        Registrarse
                                    </a>
                                </li>
                            @endif
                        @endauth

                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <footer class="py-4 mt-5 text-white">
        <div class="container">
            <p class="small mb-0">
                <i> Derechos reservados</i>
            </p>
        </div>
    </footer>

    {{-- bootstrap --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <!-- <script src="{{ asset('js/app.js') }}"></script> -->

    @stack('scripts')
</body>

</html>
