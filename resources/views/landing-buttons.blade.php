@section('content_landing_nav')
    <div class="collapse navbar-collapse" id="navbarNav">
        <div class="ms-auto d-flex gap-2 align-items-center">
            @auth
                @php $user = Auth::user(); @endphp
                @if(method_exists($user, 'isUser') && $user->isUser())
                    {{-- Usuario normal: mostrar Portal --}}
                    <a href="{{ route('resident.portal') }}" class="btn btn-sm btn-cta">Portal</a>
                @else
                    {{-- Admin y Portero: mostrar Dashboard --}}
                    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-cta">Dashboard</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-ghost">Cerrar Sesión</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-sm btn-ghost">Iniciar Sesión</a>
                <a href="{{ route('register') }}" class="btn btn-sm btn-cta">Registrarse</a>
            @endauth
        </div>
    </div>
@endsection

@section('hero_buttons')
    <div class="d-flex flex-wrap gap-3 mb-4">
        @auth
            @php $user = Auth::user(); @endphp
            @if(method_exists($user, 'isUser') && $user->isUser())
                {{-- Usuario normal: mostrar ir al Portal --}}
                <a href="{{ route('resident.portal') }}" class="btn btn-cta">Ir al Portal</a>
            @else
                {{-- Admin y Portero: mostrar ir al Dashboard --}}
                <a href="{{ route('dashboard') }}" class="btn btn-cta">Ir al Dashboard</a>
            @endif
            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-ghost">Cerrar Sesión</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="btn btn-cta">Iniciar Sesión</a>
            <a href="{{ route('register') }}" class="btn btn-ghost">Crear Cuenta</a>
        @endauth
    </div>
@endsection
