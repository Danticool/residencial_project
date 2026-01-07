@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Registrar Torre</h1>
    <form action="{{ route('torres.store') }}" method="POST">
        @csrf
        @include('torres._form')
        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="{{ route('torres.index') }}" class="btn btn-secondary">Volver</a>
    </form>
</div>
@endsection
