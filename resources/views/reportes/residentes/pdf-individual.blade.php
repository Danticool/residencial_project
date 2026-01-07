<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte Individual - {{ $residente->nombre }}</title>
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
        <h1>🏢 Reporte Individual - Residente</h1>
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
                <div class="field-value">{{ $residente->nombre }}</div>
            </div>
            <div class="field">
                <div class="field-label">Número de Cédula:</div>
                <div class="field-value">{{ $residente->cedula }}</div>
            </div>
            <div class="field">
                <div class="field-label">Teléfono/Celular:</div>
                <div class="field-value">{{ $residente->celular }}</div>
            </div>
        </div>

        <div class="section">
            <div class="section-title">🏠 Ubicación de Residencia</div>
            <div class="field">
                <div class="field-label">Torre:</div>
                <div class="field-value">{{ $residente->apartamento->torre->nombre ?? 'N/A' }}</div>
            </div>
            <div class="field">
                <div class="field-label">Apartamento:</div>
                <div class="field-value">{{ $residente->apartamento->numero ?? 'N/A' }}</div>
            </div>
        </div>

        <div class="section">
            <div class="section-title">📅 Registro del Sistema</div>
            <div class="field">
                <div class="field-label">Fecha de Registro:</div>
                <div class="field-value">{{ $residente->created_at->format('d/m/Y H:i:s') }}</div>
            </div>
            <div class="field">
                <div class="field-label">Última Actualización:</div>
                <div class="field-value">{{ $residente->updated_at->format('d/m/Y H:i:s') }}</div>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>© {{ date('Y') }} Sistema de Gestión Residencial - Todos los derechos reservados</p>
    </div>
</body>
</html>
