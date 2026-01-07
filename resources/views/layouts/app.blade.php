<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Residencial</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root{
            --accent: #06b6d4;
            --muted: #6b7280;
        }
        body{
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial;
            background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
            -webkit-font-smoothing:antialiased;
            -moz-osx-font-smoothing:grayscale;
        }
        /* Navbar tweaks to match landing look */
        .navbar-custom{
            background: linear-gradient(90deg, rgba(6,182,212,0.12), rgba(2,6,23,0.02));
            backdrop-filter: blur(6px);
        }
        .navbar-brand{font-weight:700; color:#0b1220 !important}
        .nav-link{color:#1f2937 !important}
        .nav-link:hover{color:var(--accent) !important}

        /* Content card wrapper */
        .app-container{padding-top:1rem; padding-bottom:2.5rem}
        .app-card{background:#ffffff; border-radius:.75rem; padding:1.5rem; box-shadow:0 10px 30px rgba(2,6,23,0.06); border:1px solid rgba(15,23,42,0.03)}

        /* Footer small */
        .app-footer{padding:1.25rem 0; color:var(--muted); font-size:.95rem}
        @media (min-width:992px){
            .app-card{padding:2rem}
        }
    </style>
</head>
<body>

    <!-- 🔹 NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-custom mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">🏢 Sistema Residencial</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    @auth
                        @php $user = Auth::user(); @endphp

                        {{-- Si es un usuario normal (role = user) mostrar solo enlace al portal y logout --}}
                        @if(method_exists($user, 'isUser') && $user->isUser())
                            <li class="nav-item"><a class="nav-link" href="{{ route('resident.portal') }}">Portal</a></li>
                            <li class="nav-item">
                                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger btn-sm ms-2">Cerrar Sesión</button>
                                </form>
                            </li>

                        @else
                            {{-- Admin y portero mantienen navegación completa (según permisos) --}}
                            <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('torres.index') }}">Torres</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('apartamentos.index') }}">Apartamentos</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('residentes.index') }}">Residentes</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('visitantes.index') }}">Visitantes</a></li>
                            @if($user->isAdmin())
                                <li class="nav-item"><a class="nav-link text-danger" href="{{ route('usuarios.index') }}"><strong>👥 Usuarios</strong></a></li>
                            @endif
                            <li class="nav-item">
                                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger btn-sm ms-2">Cerrar Sesión</button>
                                </form>
                            </li>
                        @endif

                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Iniciar Sesión</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Registrarse</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- 🔹 CONTENIDO (wrapper estilo tarjeta) -->
    <div class="container app-container">
        <div class="app-card">
            @yield('content')
        </div>
    </div>

    <footer class="app-footer text-center">
        <div class="container">
            <small>© {{ date('Y') }} Conjunto Residencial</small>
        </div>
    </footer>

    <!-- 🔹 SCRIPTS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
