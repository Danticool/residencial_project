@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Registrar Visitante</h1>
    <form action="{{ route('visitantes.store') }}" method="POST">
        @csrf
        @include('visitantes._form')
        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="{{ route('visitantes.index') }}" class="btn btn-secondary">Volver</a>
    </form>
</div>
@endsection
