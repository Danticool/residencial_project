@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Listado de Apartamentos</h1>
    <a href="{{ route('apartamentos.create') }}" class="btn btn-success mb-3">Nuevo Apartamento</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th><th>Número</th><th>Torre</th><th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($apartamentos as $apartamento)
                <tr>
                    <td>{{ $apartamento->id }}</td>
                    <td>{{ $apartamento->numero }}</td>
                    <td>{{ $apartamento->torre->nombre }}</td>
                    <td>
                        <a href="{{ route('apartamentos.edit', $apartamento) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('apartamentos.destroy', $apartamento) }}" method="POST" style="display:inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $apartamentos->links() }}
</div>
@endsection
