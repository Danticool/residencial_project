# Configuración de Reportes PDF

## Requisitos

Para que la funcionalidad de generar reportes en PDF funcione correctamente, necesitas instalar el paquete `barryvdh/laravel-dompdf`.

## Instalación

1. **Instala el paquete mediante Composer:**

```bash
composer require barryvdh/laravel-dompdf
```

2. **Publica la configuración (opcional pero recomendado):**

```bash
php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"
```

3. **Verifica que el paquete esté registrado en `config/app.php`:**

Busca en el archivo `config/app.php` la sección de providers y asegúrate de que esté:

```php
'providers' => [
    // ... otros providers
    Barryvdh\DomPDF\ServiceProvider::class,
],

'aliases' => [
    // ... otros aliases
    'Pdf' => Barryvdh\DomPDF\Facade\Pdf::class,
],
```

## Funcionalidades Implementadas

### 1. Reportes de Residentes

- **Reporte General PDF**: Descarga un PDF con todos los residentes y sus datos
- **Reporte Individual PDF**: Descarga un PDF de un residente específico
- **Vista Previa**: Visualiza en la web antes de descargar

**Rutas disponibles:**
- `GET /reportes/residentes/preview` - Ver previa de reportes
- `GET /reportes/residentes/descargar` - Descargar PDF completo
- `GET /reportes/residentes/descargar/{id}` - Descargar PDF individual

### 2. Reportes de Visitantes

- **Reporte General PDF**: Descarga un PDF con todos los visitantes y sus datos
- **Reporte Individual PDF**: Descarga un PDF de un visitante específico
- **Reporte por Fechas**: Descarga un PDF filtrado por rango de fechas
- **Vista Previa**: Visualiza en la web antes de descargar

**Rutas disponibles:**
- `GET /reportes/visitantes/preview` - Ver previa de reportes
- `GET /reportes/visitantes/descargar` - Descargar PDF completo
- `GET /reportes/visitantes/descargar/{id}` - Descargar PDF individual
- `GET /reportes/visitantes/descargar-por-fechas` - Descargar PDF por fechas

## Uso

### En las vistas

Los botones de reporte están integrados en:

1. **Módulo de Residentes**
   - Botón "Reporte PDF" en la lista de residentes
   - Botón de descarga individual en cada fila

2. **Módulo de Visitantes**
   - Botón "Reporte PDF" en la lista de visitantes
   - Botón de descarga individual en cada fila

### En las rutas

Puedes acceder a los reportes directamente mediante URLs:

```
# Residentes
/reportes/residentes/preview
/reportes/residentes/descargar
/reportes/residentes/descargar/1

# Visitantes
/reportes/visitantes/preview
/reportes/visitantes/descargar
/reportes/visitantes/descargar/1
```

## Información incluida en los Reportes

### Reporte de Residentes
- Nombre completo
- Número de cédula
- Teléfono/Celular
- Torre
- Número de apartamento
- Fecha de registro

### Reporte de Visitantes
- Nombre completo
- Número de cédula
- Torre visitada
- Apartamento visitado
- Fecha y hora de ingreso
- Fecha y hora de salida
- Duración de la visita (en horas)

### Reporte Individual (Residentes)
- Información personal completa
- Ubicación de residencia
- Fechas de registro y actualización

### Reporte Individual (Visitantes)
- Información personal completa
- Ubicación de visita
- Período exacto de visita con duración calculada
- Fechas de registro y actualización

## Solución de Problemas

Si encuentras errores al generar PDFs:

1. **Error de fuentes**: Instala los paquetes necesarios del sistema:
   ```bash
   # En Windows (si usas WSL o Git Bash)
   # Generalmente no es necesario
   
   # En Linux/Mac
   sudo apt-get install fontconfig-config fonts-dejavu
   ```

2. **Permisos de carpetas**: Asegúrate de que la carpeta `storage` tenga permisos de escritura:
   ```bash
   chmod -R 775 storage/
   ```

3. **Memoria insuficiente**: Si los PDFs son muy grandes, aumenta el limite de memoria en `php.ini`:
   ```ini
   memory_limit = 256M
   ```

## Personalización

Para personalizar el diseño de los PDFs, edita los archivos de vista en:

```
resources/views/reportes/
├── residentes/
│   ├── pdf.blade.php
│   ├── pdf-individual.blade.php
│   └── preview.blade.php
└── visitantes/
    ├── pdf.blade.php
    ├── pdf-individual.blade.php
    ├── pdf-fechas.blade.php
    └── preview.blade.php
```
