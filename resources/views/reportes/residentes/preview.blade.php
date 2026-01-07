@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3>📊 Reporte de Residentes</h3>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <a href="{{ route('reportes.residentes.descargar') }}" class="btn btn-primary">
                            <i class="fas fa-file-pdf"></i> Descargar PDF
                        </a>
                        <a href="{{ route('residentes.index') }}" class="btn btn-secondary">
                            Volver
                        </a>
                    </div>

                    <table class="table table-striped table-hover">
                        <thead class="table-primary">
                            <tr>
                                <th>Nombre</th>
                                <th>Cédula</th>
                                <th>Celular</th>
                                <th>Torre</th>
                                <th>Apartamento</th>
                                <th>Fecha de Registro</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($residentes as $residente)
                                <tr>
                                    <td>{{ $residente->nombre }}</td>
                                    <td>{{ $residente->cedula }}</td>
                                    <td>{{ $residente->celular }}</td>
                                    <td>{{ $residente->apartamento->torre->nombre ?? 'N/A' }}</td>
                                    <td>{{ $residente->apartamento->numero ?? 'N/A' }}</td>
                                    <td>{{ $residente->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <a href="{{ route('reportes.residentes.descargar-individual', $residente->id) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-download"></i> PDF
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">No hay residentes registrados</td>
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
