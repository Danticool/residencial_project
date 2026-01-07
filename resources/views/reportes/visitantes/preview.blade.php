@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3>📊 Reporte de Visitantes</h3>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <a href="{{ route('reportes.visitantes.descargar') }}" class="btn btn-primary">
                            <i class="fas fa-file-pdf"></i> Descargar PDF
                        </a>
                        <a href="{{ route('visitantes.index') }}" class="btn btn-secondary">
                            Volver
                        </a>
                    </div>

                    <table class="table table-striped table-hover">
                        <thead class="table-primary">
                            <tr>
                                <th>Nombre</th>
                                <th>Cédula</th>
                                <th>Torre</th>
                                <th>Apartamento</th>
                                <th>Fecha Ingreso</th>
                                <th>Fecha Salida</th>
                                <th>Duración</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($visitantes as $visitante)
                                <tr>
                                    <td>{{ $visitante->nombre }}</td>
                                    <td>{{ $visitante->cedula }}</td>
                                    <td>{{ $visitante->apartamento->torre->nombre ?? 'N/A' }}</td>
                                    <td>{{ $visitante->apartamento->numero ?? 'N/A' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($visitante->fecha_ingreso)->format('d/m/Y H:i') }}</td>
                                    <td>{{ $visitante->fecha_salida ? \Carbon\Carbon::parse($visitante->fecha_salida)->format('d/m/Y H:i') : 'En visita' }}</td>
                                    <td>
                                        @if($visitante->fecha_salida)
                                            {{ \Carbon\Carbon::parse($visitante->fecha_ingreso)->diffInHours(\Carbon\Carbon::parse($visitante->fecha_salida)) }} hrs
                                        @else
                                            ---
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('reportes.visitantes.descargar-individual', $visitante->id) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-download"></i> PDF
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted">No hay visitantes registrados</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
