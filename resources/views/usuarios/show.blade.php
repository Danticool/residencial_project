@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Detalles del Usuario</h1>
        <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Volver</a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Información del Usuario</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6 class="text-muted">ID de Usuario:</h6>
                            <p><strong>#{{ $usuario->id }}</strong></p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Rol:</h6>
                            <p>
                                <span class="badge bg-{{ $usuario->isAdmin() ? 'danger' : 'info' }} fs-6">
                                    {{ $usuario->getRoleNameAttribute() }}
                                </span>
                            </p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6 class="text-muted">Nombre Completo:</h6>
                            <p><strong>{{ $usuario->name }}</strong></p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Correo Electrónico:</h6>
                            <p><strong>{{ $usuario->email }}</strong></p>
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6 class="text-muted">Fecha de Registro:</h6>
                            <p><strong>{{ $usuario->created_at->format('d/m/Y H:i:s') }}</strong></p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Última Actualización:</h6>
                            <p><strong>{{ $usuario->updated_at->format('d/m/Y H:i:s') }}</strong></p>
                        </div>
                    </div>

                    <div class="alert alert-light" role="alert">
                        <strong>Estado:</strong> Usuario {{ $usuario->isAdmin() ? 'administrador' : 'regular' }} activo
                    </div>

                    <div class="d-flex gap-2">
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('usuarios.edit', $usuario) }}" class="btn btn-warning">✎ Editar</a>
                            @if(auth()->id() !== $usuario->id)
                                <form action="{{ route('usuarios.destroy', $usuario) }}" method="POST" style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('¿Está seguro?')">🗑 Eliminar</button>
                                </form>
                            @endif
                        @endif
                        <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">← Volver</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
