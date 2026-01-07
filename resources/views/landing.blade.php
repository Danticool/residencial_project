<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido al Sistema Residencial</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root{
            --accent: #0891b2;
            --text-primary: #1f2937;
            --text-secondary: #6b7280;
            --border-light: #e5e7eb;
            --bg-light: #f9fafb;
        }
        html,body{height:100%;}
        body {
            background: linear-gradient(180deg, #ffffff 0%, #f3f4f6 100%);
            color: var(--text-primary);
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial;
            -webkit-font-smoothing:antialiased;
            -moz-osx-font-smoothing:grayscale;
        }
        .navbar {
            background: white;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .navbar-brand{font-weight:700; color:var(--text-primary); letter-spacing:0.2px}
        .navbar-toggler{border-color:var(--border-light)}
        .navbar-toggler-icon{background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='%231f2937' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e")}
        .hero {
            padding: 4rem 0;
        }
        .hero-card{
            background: white;
            border-radius: 1rem;
            padding: 2.5rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            border: 1px solid var(--border-light);
        }
        .h1-hero{font-weight:700; font-size:2.25rem; line-height:1.05; color:var(--text-primary)}
        .lead-hero{color:var(--text-secondary); font-size:1.05rem}
        .btn-cta{
            background: linear-gradient(90deg,var(--accent), #0d9488);
            color:white; border-radius: 40px; padding: .75rem 1.6rem; font-weight:700;
            box-shadow: 0 4px 12px rgba(8,145,178,0.25);
            border: none;
        }
        .btn-cta:hover{
            background: linear-gradient(90deg,#0891b2, #0d9488);
            color: white;
        }
        .btn-ghost{border-radius:40px; border:1px solid var(--border-light); color:var(--text-primary); background:white}
        .btn-ghost:hover{background:var(--bg-light); color:var(--text-primary)}
        .feature-card{background:var(--bg-light); border-radius:.75rem; padding:1rem; border:1px solid var(--border-light)}
        .feature-icon{width:44px;height:44px;border-radius:10px; display:inline-flex; align-items:center; justify-content:center; margin-right:12px; background:linear-gradient(180deg,#06b6d4,var(--accent)); color:white}
        .footer{padding:2rem 0; color:var(--text-secondary); background:var(--bg-light); border-top:1px solid var(--border-light)}
        .card {background: white; border:1px solid var(--border-light); box-shadow: 0 2px 8px rgba(0,0,0,0.06)}
        .card .card-title{color:var(--text-primary); font-weight:700}
        .card .card-text{color:var(--text-secondary)}
        .form-control{background:white; border:1px solid var(--border-light); color:var(--text-primary)}
        .form-control:focus{border-color:var(--accent); box-shadow:0 0 0 3px rgba(8,145,178,0.1)}
        .form-label{color:var(--text-primary); font-weight:600}
        a { color: var(--accent); text-decoration:none }
        a:hover { text-decoration:underline }
        h3, h5{color:var(--text-primary)}
        p{color:var(--text-secondary)}
        @media (max-width:767px){
            .h1-hero{font-size:1.6rem}
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg py-3">
        <div class="container">
            <a class="navbar-brand" href="#">Residencial<span style="color:var(--accent)">+</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="ms-auto d-flex gap-2 align-items-center">
                    @auth
                        @php $user = Auth::user(); @endphp
                        @if(method_exists($user, 'isUser') && $user->isUser())
                            <a href="{{ route('resident.portal') }}" class="btn btn-sm btn-cta">Portal</a>
                        @else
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
        </div>
    </nav>

    <main class="hero">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <div class="hero-card">
                        <h1 class="h1-hero mb-3">Gestiona tu comunidad residencial con simplicidad</h1>
                        <p class="lead-hero mb-4">Administra torres, apartamentos, residentes y visitantes desde una única interfaz rápida y segura. Ideal para administradores y juntas de condominio.</p>

                        <div class="d-flex flex-wrap gap-3 mb-4">
                            @auth
                                @php $user = Auth::user(); @endphp
                                @if(method_exists($user, 'isUser') && $user->isUser())
                                    <a href="{{ route('resident.portal') }}" class="btn btn-cta">Ir al Portal</a>
                                @else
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

                        <div class="row g-2">
                            <div class="col-6">
                                <div class="feature-card d-flex align-items-center">
                                    <div class="feature-icon">🏢</div>
                                    <div>
                                        <div style="font-weight:600">Torres</div>
                                        <div style="font-size:.85rem;color:var(--text-secondary)">Organiza bloques y unidades</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="feature-card d-flex align-items-center">
                                    <div class="feature-icon">🏠</div>
                                    <div>
                                        <div style="font-weight:600">Apartamentos</div>
                                        <div style="font-size:.85rem;color:var(--text-secondary)">Control de unidades y propietarios</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="feature-card d-flex align-items-center mt-2">
                                    <div class="feature-icon">👥</div>
                                    <div>
                                        <div style="font-weight:600">Residentes</div>
                                        <div style="font-size:.85rem;color:var(--text-secondary)">Historial y datos de contacto</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="feature-card d-flex align-items-center mt-2">
                                    <div class="feature-icon">🚪</div>
                                    <div>
                                        <div style="font-weight:600">Visitantes</div>
                                        <div style="font-size:.85rem;color:var(--text-secondary)">Registro de entradas y salidas</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div style="border-radius:1rem; overflow:hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                        <img src="/images/conjunto.jpg" alt="Conjunto residencial" style="width:100%; height:420px; object-fit:cover; display:block;">
                    </div>
                </div>
            </div>
        </div>
    </main>

    <section id="apartamentos" class="py-5">
        <div class="container">
            <div class="row mb-4">
                <div class="col-lg-8 mx-auto text-center">
                    <h3 style="font-weight:700">Apartamentos destacados</h3>
                    <p style="color:var(--text-secondary)">Unidades disponibles. Contáctanos si te interesa alguna.</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100" style="border-radius:.8rem; overflow:hidden;">
                        <img src="/images/apartamento1.jpg" class="card-img-top" alt="Apto 101" style="height:220px; object-fit:cover;">
                        <div class="card-body" style="color:var(--text-primary);background:white;">
                            <h5 class="card-title">Apto 101 - Torre A</h5>
                            <p class="card-text" style="color:var(--text-secondary)">2 habitaciones • 1 baño • 78 m²</p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <strong>$85,000,000</strong>
                                <a href="#contact" class="btn btn-sm btn-cta">Contactar</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100" style="border-radius:.8rem; overflow:hidden;">
                        <img src="/images/apartamento2.jpg" class="card-img-top" alt="Apto 204" style="height:220px; object-fit:cover;">
                        <div class="card-body" style="color:var(--text-primary);background:white;">
                            <h5 class="card-title">Apto 204 - Torre B</h5>
                            <p class="card-text" style="color:var(--text-secondary)">3 habitaciones • 2 baños • 110 m²</p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <strong>$120,000,000</strong>
                                <a href="#contact" class="btn btn-sm btn-cta">Contactar</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100" style="border-radius:.8rem; overflow:hidden;">
                        <img src="/images/apartamento3.jpg" class="card-img-top" alt="Apto 309" style="height:220px; object-fit:cover;">
                        <div class="card-body" style="color:var(--text-primary);background:white;">
                            <h5 class="card-title">Apto 309 - Torre C</h5>
                            <p class="card-text" style="color:var(--text-secondary)">1 habitación • 1 baño • 48 m²</p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <strong>$58,000,000</strong>
                                <a href="#contact" class="btn btn-sm btn-cta">Contactar</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="contact" class="py-5" style="background:var(--bg-light);">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-md-6">
                    <h3 style="font-weight:700;color:var(--text-primary)">¿Interesado en una unidad?</h3>
                    <p style="color:var(--text-secondary)">Déjanos tus datos y te contactaremos con información.</p>
                    <ul style="color:var(--text-secondary); list-style:none; padding-left:0">
                        <li>📍 Dirección: Calle F 123, Ciudad</li>
                        <li>📞 Teléfono: +57 123 456 789</li>
                        <li>✉️ Email: ventas@residencial.com</li>
                    </ul>
                    <div class="mt-3">
                        <a href="mailto:ventas@residencial.com?subject=Interés%20en%20apartamento" class="btn btn-ghost">Enviar email</a>
                        <a href="tel:+57123456789" class="btn btn-cta">Llamar ahora</a>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card p-4" style="background:white; border-radius:.8rem; border:1px solid var(--border-light); box-shadow: 0 2px 8px rgba(0,0,0,0.06);">
                        <h5 style="font-weight:700;color:var(--text-primary)">Formulario de contacto</h5>
                        <p style="color:var(--text-secondary); font-size:.95rem">Escribe tu mensaje y te responderemos pronto.</p>
                        <form onsubmit="event.preventDefault(); sendContact();">
                            <div class="mb-3">
                                <label class="form-label" style="color:var(--text-primary)">Nombre</label>
                                <input id="contact_name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" style="color:var(--text-primary)">Correo electrónico</label>
                                <input id="contact_email" type="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" style="color:var(--text-primary)">Mensaje</label>
                                <textarea id="contact_message" class="form-control" rows="4" required></textarea>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-cta">Enviar</button>
                                <button type="reset" class="btn btn-ghost">Limpiar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="features" class="py-5">
        <div class="container">
            <div class="row text-center mb-4">
                <div class="col-lg-8 mx-auto">
                    <h3 style="font-weight:700">Características destacadas</h3>
                    <p style="color:var(--text-secondary)">Herramientas pensadas para mejorar la gestión del edificio.</p>
                </div>
            </div>
            <div class="row g-3">
                <div class="col-md-3">
                    <div class="p-3 feature-card text-center">
                        <div style="font-size:1.6rem">🔒</div>
                        <div style="font-weight:600;margin-top:.5rem;color:var(--text-primary)">Seguridad</div>
                        <div style="color:var(--text-secondary); font-size:.9rem">Control de accesos</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3 feature-card text-center">
                        <div style="font-size:1.6rem">⚡</div>
                        <div style="font-weight:600;margin-top:.5rem;color:var(--text-primary)">Rápido</div>
                        <div style="color:var(--text-secondary); font-size:.9rem">Interfaces ágiles</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3 feature-card text-center">
                        <div style="font-size:1.6rem">📊</div>
                        <div style="font-weight:600;margin-top:.5rem;color:var(--text-primary)">Reportes</div>
                        <div style="color:var(--text-secondary); font-size:.9rem">Datos y estadísticas</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3 feature-card text-center">
                        <div style="font-size:1.6rem">🧑‍💼</div>
                        <div style="font-weight:600;margin-top:.5rem;color:var(--text-primary)">Usuarios</div>
                        <div style="color:var(--text-secondary); font-size:.9rem">Roles y permisos</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container text-center">
            <div style="font-size:.9rem;color:var(--text-secondary)">© {{ date('Y') }} Conjunto Residencial</div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function sendContact() {
            const name = document.getElementById('contact_name').value || '';
            const email = document.getElementById('contact_email').value || '';
            const message = document.getElementById('contact_message').value || '';
            const subject = encodeURIComponent('Interés en apartamento - ' + name);
            const body = encodeURIComponent('Nombre: ' + name + "\nCorreo: " + email + "\n\nMensaje:\n" + message);
            window.location.href = `mailto:ventas@residencial.com?subject=${subject}&body=${body}`;
        }
    </script>
</body>
</html>
