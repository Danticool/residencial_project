@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>👥 Gestión de Usuarios</h1>
        <a href="{{ route('usuarios.create') }}" class="btn btn-success">+ Nuevo Usuario</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>✓ Éxito!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>✗ Error!</strong> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Usuarios del Sistema</h5>
        </div>
        <div class="card-body">
            @if($usuarios->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Correo</th>
                                <th>Rol</th>
                                <th>Fecha de Registro</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($usuarios as $usuario)
                                <tr>
                                    <td><strong>#{{ $usuario->id }}</strong></td>
                                    <td>{{ $usuario->name }}</td>
                                    <td>{{ $usuario->email }}</td>
                                    <td>
                                        <span class="badge bg-{{ $usuario->isAdmin() ? 'danger' : 'info' }}">
                                            {{ $usuario->getRoleNameAttribute() }}
                                        </span>
                                    </td>
                                    <td>{{ $usuario->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('usuarios.show', $usuario) }}" class="btn btn-sm btn-info" title="Ver detalles">
                                                <i class="fas fa-eye"></i> Ver
                                            </a>
                                            <a href="{{ route('usuarios.edit', $usuario) }}" class="btn btn-sm btn-warning" title="Editar">
                                                <i class="fas fa-edit"></i> Editar
                                            </a>
                                            @if(auth()->id() !== $usuario->id)
                                                <form action="{{ route('usuarios.destroy', $usuario) }}" method="POST" style="display:none" id="delete-form-{{ $usuario->id }}">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                                <button type="button" class="btn btn-sm btn-danger" title="Eliminar" onclick="if(confirm('¿Está seguro?')) document.getElementById('delete-form-{{ $usuario->id }}').submit();">
                                                    <i class="fas fa-trash"></i> Eliminar
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $usuarios->links() }}
                </div>
            @else
                <div class="alert alert-info" role="alert">
                    <strong>ℹ Información:</strong> No hay usuarios registrados en el sistema.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
