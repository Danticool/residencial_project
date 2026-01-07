@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Registrar Residente</h1>
    <form action="{{ route('residentes.store') }}" method="POST">
        @csrf
        @include('residentes._form')
        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="{{ route('residentes.index') }}" class="btn btn-secondary">Volver</a>
    </form>
</div>
@endsection
