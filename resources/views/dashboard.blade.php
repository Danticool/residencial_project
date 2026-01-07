@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">👋 Bienvenido {{ Auth::user()->name }}! <span class="badge bg-{{ Auth::user()->isAdmin() ? 'danger' : 'info' }}">{{ Auth::user()->getRoleNameAttribute() }}</span></h4>
                </div>
                <div class="card-body">
                    <p>Selecciona un módulo para comenzar a gestionar tu conjunto residencial.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">🏢 Módulos de Gestión</h5>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        @if(!Auth::user()->isPortero())
                            <a href="{{ route('torres.index') }}" class="list-group-item list-group-item-action">
                                <strong>🏢 Torres</strong>
                                <p class="small mb-0 text-muted">Gestionar bloques y estructuras</p>
                            </a>
                            <a href="{{ route('apartamentos.index') }}" class="list-group-item list-group-item-action">
                                <strong>🏠 Apartamentos</strong>
                                <p class="small mb-0 text-muted">Gestionar unidades residenciales</p>
                            </a>
                        @endif
                        <a href="{{ route('residentes.index') }}" class="list-group-item list-group-item-action">
                            <strong>👥 Residentes</strong>
                            <p class="small mb-0 text-muted">Gestionar habitantes registrados</p>
                        </a>
                        <a href="{{ route('visitantes.index') }}" class="list-group-item list-group-item-action">
                            <strong>🚪 Visitantes</strong>
                            <p class="small mb-0 text-muted">Gestionar registro de visitas</p>
                        </a>
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('usuarios.index') }}" class="list-group-item list-group-item-action bg-light border-danger">
                                <strong class="text-danger">👥 Usuarios del Sistema</strong>
                                <p class="small mb-0 text-muted">Gestionar usuarios y roles (ADMIN)</p>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        @if(!Auth::user()->isPortero())
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">📊 Reportes PDF</h5>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        <a href="{{ route('reportes.residentes.preview') }}" class="list-group-item list-group-item-action">
                            <strong>📋 Reporte Residentes</strong>
                            <p class="small mb-0 text-muted">Descargar listado completo de residentes</p>
                        </a>
                        <a href="{{ route('reportes.visitantes.preview') }}" class="list-group-item list-group-item-action">
                            <strong>📋 Reporte Visitantes</strong>
                            <p class="small mb-0 text-muted">Descargar listado completo de visitantes</p>
                        </a>
                    </div>
                    <div class="mt-3 p-3 bg-light rounded">
                        <small class="text-muted">
                            <strong>Nota:</strong> Los reportes incluyen toda la información de cada persona:
                            nombre, cédula, ubicación (torre y apartamento), y fechas relevantes.
                        </small>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection