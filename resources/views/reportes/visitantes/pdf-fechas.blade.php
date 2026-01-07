<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte de Visitantes por Fechas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
            line-height: 1.6;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #0b1220;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            color: #0b1220;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0;
            color: #666;
            font-size: 12px;
        }
        .filters {
            background-color: #f1f5f9;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            font-size: 11px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        thead {
            background-color: #06b6d4;
            color: white;
        }
        th {
            padding: 12px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #ddd;
            font-size: 11px;
        }
        td {
            padding: 10px;
            border: 1px solid #ddd;
            font-size: 10px;
        }
        tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
        .date {
            text-align: right;
            margin-bottom: 20px;
            font-size: 11px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>👥 Reporte de Visitantes</h1>
        <p>Sistema de Gestión Residencial</p>
    </div>

    <div class="date">
        <strong>Generado:</strong> {{ date('d/m/Y H:i:s') }}
    </div>

    @if($fechaInicio || $fechaFin)
        <div class="filters">
            <strong>Filtros Aplicados:</strong>
            @if($fechaInicio)
                <p>Desde: {{ \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y') }}</p>
            @endif
            @if($fechaFin)
                <p>Hasta: {{ \Carbon\Carbon::parse($fechaFin)->format('d/m/Y') }}</p>
            @endif
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Cédula</th>
                <th>Torre</th>
                <th>Apartamento</th>
                <th>Fecha Ingreso</th>
                <th>Fecha Salida</th>
                <th>Duración</th>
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
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; color: #999;">No hay visitantes en este período</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p><strong>Total de Visitantes:</strong> {{ count($visitantes) }}</p>
        <p>© {{ date('Y') }} Sistema de Gestión Residencial - Todos los derechos reservados</p>
    </div>
</body>
</html>
