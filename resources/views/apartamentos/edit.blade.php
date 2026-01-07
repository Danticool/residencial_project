@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Editar Apartamento</h1>
    <form action="{{ route('apartamentos.update', $apartamento) }}" method="POST">
        @csrf @method('PUT')
        @include('apartamentos._form')
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="{{ route('apartamentos.index') }}" class="btn btn-secondary">Volver</a>
    </form>
</div>
@endsection
