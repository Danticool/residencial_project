<?php /* Blade view: resources/views/residentes/portal.blade.php */ ?>
@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Portal del Residente</h1>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Volver</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        <div class="col-md-7">
            <div class="card p-3 mb-3">
                <h5 class="mb-3">Noticias y comunicados</h5>
                <p class="text-muted">Aquí recibirás las noticias importantes del conjunto. Los avisos enviados por residentes aparecen abajo.</p>

                <div class="mt-3">
                    @if(count($reports) === 0)
                        <p class="text-muted">No hay avisos recientes.</p>
                    @else
                        @foreach($reports as $r)
                            <div class="mb-3 border rounded p-3">
                                <div class="d-flex justify-content-between">
                                    <strong>{{ $r['title'] }}</strong>
                                    <small class="text-muted">{{ $r['created_at'] }}</small>
                                </div>
                                <div class="text-secondary">Por: {{ $r['user_name'] }}</div>
                                <p class="mt-2">{{ $r['message'] }}</p>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card p-3">
                <h5>Informar algo importante</h5>
                <p class="text-muted">Envía un aviso a la administración y a la comunidad. Tu mensaje quedará registrado.</p>

                <form method="POST" action="{{ route('resident.portal.report') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Título</label>
                        <input name="title" class="form-control" required maxlength="120">
                        @error('title')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Mensaje</label>
                        <textarea name="message" class="form-control" rows="5" required maxlength="2000"></textarea>
                        @error('message')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button class="btn btn-primary">Enviar aviso</button>
                        <button type="reset" class="btn btn-outline-secondary">Limpiar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
