@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Editar Torre</h1>
    <form action="{{ route('torres.update', $torre) }}" method="POST">
        @csrf @method('PUT')
        @include('torres._form')
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="{{ route('torres.index') }}" class="btn btn-secondary">Volver</a>
    </form>
</div>
@endsection
