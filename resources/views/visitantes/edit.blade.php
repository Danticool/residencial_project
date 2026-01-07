@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Editar Visitante</h1>
    <form action="{{ route('visitantes.update', $visitante) }}" method="POST">
        @csrf @method('PUT')
        @include('visitantes._form')
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="{{ route('visitantes.index') }}" class="btn btn-secondary">Volver</a>
    </form>
</div>
@endsection
