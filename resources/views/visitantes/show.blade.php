@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Detalles del Visitante</h1>
        <a href="{{ route('visitantes.index') }}" class="btn btn-secondary">Volver</a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Información del Visitante</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label"><strong>Nombre Completo:</strong></label>
                        <p class="form-control-plaintext">{{ $visitante->nombre }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><strong>Cédula:</strong></label>
                        <p class="form-control-plaintext">{{ $visitante->cedula }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><strong>Torre:</strong></label>
                        <p class="form-control-plaintext">{{ $visitante->apartamento->torre->nombre }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><strong>Apartamento:</strong></label>
                        <p class="form-control-plaintext">{{ $visitante->apartamento->numero }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><strong>Fecha de Ingreso:</strong></label>
                        <p class="form-control-plaintext">
                            @if($visitante->fecha_ingreso)
                                {{ \Carbon\Carbon::parse($visitante->fecha_ingreso)->format('d/m/Y H:i') }}
                            @else
                                <span class="text-muted">No registrada</span>
                            @endif
                        </p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><strong>Fecha de Salida:</strong></label>
                        <p class="form-control-plaintext">
                            @if($visitante->fecha_salida)
                                {{ \Carbon\Carbon::parse($visitante->fecha_salida)->format('d/m/Y H:i') }}
                            @else
                                <span class="text-muted">Aún se encuentra en el conjunto</span>
                            @endif
                        </p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><strong>Registrado el:</strong></label>
                        <p class="form-control-plaintext">{{ $visitante->created_at->format('d/m/Y H:i:s') }}</p>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('visitantes.index') }}" class="btn btn-secondary">Volver</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
