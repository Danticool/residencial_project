@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Detalles del Residente</h1>
        <a href="{{ route('residentes.index') }}" class="btn btn-secondary">Volver</a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Información del Residente</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label"><strong>Nombre Completo:</strong></label>
                        <p class="form-control-plaintext">{{ $residente->nombre }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><strong>Cédula:</strong></label>
                        <p class="form-control-plaintext">{{ $residente->cedula }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><strong>Celular:</strong></label>
                        <p class="form-control-plaintext">
                            @if($residente->celular)
                                {{ $residente->celular }}
                            @else
                                <span class="text-muted">No registrado</span>
                            @endif
                        </p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><strong>Torre:</strong></label>
                        <p class="form-control-plaintext">{{ $residente->apartamento->torre->nombre }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><strong>Apartamento:</strong></label>
                        <p class="form-control-plaintext">{{ $residente->apartamento->numero }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><strong>Registrado el:</strong></label>
                        <p class="form-control-plaintext">{{ $residente->created_at->format('d/m/Y H:i:s') }}</p>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('residentes.index') }}" class="btn btn-secondary">Volver</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
