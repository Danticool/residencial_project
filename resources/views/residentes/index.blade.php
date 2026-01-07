@extends('layouts.app')
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Listado de Residentes</h1>
        <div>
            <a href="{{ route('residentes.create') }}" class="btn btn-success">Nuevo Residente</a>
            <a href="{{ route('reportes.residentes.preview') }}" class="btn btn-info">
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
                <th>ID</th><th>Nombre</th><th>Cédula</th><th>Celular</th><th>Apartamento</th><th>Torre</th><th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($residentes as $r)
                <tr>
                    <td>{{ $r->id }}</td>
                    <td>{{ $r->nombre }}</td>
                    <td>{{ $r->cedula }}</td>
                    <td>{{ $r->celular }}</td>
                    <td>{{ $r->apartamento->numero }}</td>
                    <td>{{ $r->apartamento->torre->nombre }}</td>
                    <td>
                        <a href="{{ route('residentes.edit', $r) }}" class="btn btn-warning btn-sm">Editar</a>
                        <a href="{{ route('reportes.residentes.descargar-individual', $r->id) }}" class="btn btn-info btn-sm" title="Descargar PDF individual">
                            <i class="fas fa-download"></i>
                        </a>
                        <form action="{{ route('residentes.destroy', $r) }}" method="POST" style="display:inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $residentes->links() }}
</div>
@endsection
