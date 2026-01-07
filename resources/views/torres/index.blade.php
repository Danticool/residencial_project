@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Listado de Torres</h1>

    <a href="{{ route('torres.create') }}" class="btn btn-success mb-3">Nueva Torre</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th><th>Nombre</th><th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($torres as $torre)
                <tr>
                    <td>{{ $torre->id }}</td>
                    <td>{{ $torre->nombre }}</td>
                    <td>
                        <a href="{{ route('torres.edit', $torre) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('torres.destroy', $torre) }}" method="POST" style="display:inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $torres->links() }}
</div>
@endsection
