<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte Individual - {{ $visitante->nombre }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
            line-height: 1.8;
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
        .content {
            margin-top: 30px;
        }
        .section {
            margin-bottom: 25px;
        }
        .section-title {
            background-color: #06b6d4;
            color: white;
            padding: 10px 15px;
            font-weight: bold;
            border-radius: 4px;
            margin-bottom: 15px;
        }
        .field {
            display: flex;
            padding: 10px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        .field-label {
            font-weight: bold;
            width: 30%;
            color: #0b1220;
        }
        .field-value {
            width: 70%;
            color: #333;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #ddd;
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
        <h1>👥 Reporte Individual - Visitante</h1>
        <p>Sistema de Gestión Residencial</p>
    </div>

    <div class="date">
        <strong>Generado:</strong> {{ date('d/m/Y H:i:s') }}
    </div>

    <div class="content">
        <div class="section">
            <div class="section-title">📋 Información Personal</div>
            <div class="field">
                <div class="field-label">Nombre Completo:</div>
                <div class="field-value">{{ $visitante->nombre }}</div>
            </div>
            <div class="field">
                <div class="field-label">Número de Cédula:</div>
                <div class="field-value">{{ $visitante->cedula }}</div>
            </div>
        </div>

        <div class="section">
            <div class="section-title">🏠 Ubicación de Visita</div>
            <div class="field">
                <div class="field-label">Torre:</div>
                <div class="field-value">{{ $visitante->apartamento->torre->nombre ?? 'N/A' }}</div>
            </div>
            <div class="field">
                <div class="field-label">Apartamento:</div>
                <div class="field-value">{{ $visitante->apartamento->numero ?? 'N/A' }}</div>
            </div>
        </div>

        <div class="section">
            <div class="section-title">📅 Período de Visita</div>
            <div class="field">
                <div class="field-label">Fecha/Hora Ingreso:</div>
                <div class="field-value">{{ \Carbon\Carbon::parse($visitante->fecha_ingreso)->format('d/m/Y H:i:s') }}</div>
            </div>
            <div class="field">
                <div class="field-label">Fecha/Hora Salida:</div>
                <div class="field-value">{{ $visitante->fecha_salida ? \Carbon\Carbon::parse($visitante->fecha_salida)->format('d/m/Y H:i:s') : 'En visita' }}</div>
            </div>
            @if($visitante->fecha_salida)
                <div class="field">
                    <div class="field-label">Duración de Visita:</div>
                    <div class="field-value">
                        {{ \Carbon\Carbon::parse($visitante->fecha_ingreso)->diffInHours(\Carbon\Carbon::parse($visitante->fecha_salida)) }} horas
                        {{ \Carbon\Carbon::parse($visitante->fecha_ingreso)->diffInMinutes(\Carbon\Carbon::parse($visitante->fecha_salida)) % 60 }} minutos
                    </div>
                </div>
            @endif
        </div>

        <div class="section">
            <div class="section-title">📝 Registro del Sistema</div>
            <div class="field">
                <div class="field-label">Fecha de Registro:</div>
                <div class="field-value">{{ $visitante->created_at->format('d/m/Y H:i:s') }}</div>
            </div>
            <div class="field">
                <div class="field-label">Última Actualización:</div>
                <div class="field-value">{{ $visitante->updated_at->format('d/m/Y H:i:s') }}</div>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>© {{ date('Y') }} Sistema de Gestión Residencial - Todos los derechos reservados</p>
    </div>
</body>
</html>
