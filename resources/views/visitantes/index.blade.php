@extends('layouts.app')
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Listado de Visitantes</h1>
        <div>
            <a href="{{ route('visitantes.create') }}" class="btn btn-success">Nuevo Visitante</a>
            <a href="{{ route('reportes.visitantes.preview') }}" class="btn btn-info">
                <i class="fas fa-file-pdf"></i> Reporte PDF
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-hover">
        <thead class="table-light">
            <tr>
                <th>ID</th><th>Nombre</th><th>Cédula</th><th>Apartamento</th><th>Torre</th><th>Ingreso</th><th>Salida</th><th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($visitantes as $v)
                <tr>
                    <td>{{ $v->id }}</td>
                    <td>{{ $v->nombre }}</td>
                    <td>{{ $v->cedula }}</td>
                    <td>{{ $v->apartamento->numero }}</td>
                    <td>{{ $v->apartamento->torre->nombre }}</td>
                    <td>
                        @if($v->fecha_ingreso)
                            {{ \Carbon\Carbon::parse($v->fecha_ingreso)->format('d/m/Y H:i') }}
                        @else
                            <span class="text-muted">No registrada</span>
                        @endif
                    </td>
                    <td>
                        @if($v->fecha_salida)
                            {{ \Carbon\Carbon::parse($v->fecha_salida)->format('d/m/Y H:i') }}
                        @else
                            Aún en el conjunto
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('visitantes.edit', $v) }}" class="btn btn-warning btn-sm">Editar</a>
                        <a href="{{ route('reportes.visitantes.descargar-individual', $v->id) }}" class="btn btn-info btn-sm" title="Descargar PDF individual">
                            <i class="fas fa-download"></i>
                        </a>
                        <form action="{{ route('visitantes.destroy', $v) }}" method="POST" style="display:inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $visitantes->links() }}
</div>
@endsection
