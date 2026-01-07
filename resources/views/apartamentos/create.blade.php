@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Registrar Apartamento</h1>
    <form action="{{ route('apartamentos.store') }}" method="POST">
        @csrf
        @include('apartamentos._form')
        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="{{ route('apartamentos.index') }}" class="btn btn-secondary">Volver</a>
    </form>
</div>
@endsection
