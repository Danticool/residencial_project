@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Editar Residente</h1>
    <form action="{{ route('residentes.update', $residente) }}" method="POST">
        @csrf @method('PUT')
        @include('residentes._form')
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="{{ route('residentes.index') }}" class="btn btn-secondary">Volver</a>
    </form>
</div>
@endsection
