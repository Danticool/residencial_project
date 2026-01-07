# 📊 SISTEMA DE REPORTES PDF

## ✅ Funcionalidades Implementadas

He agregado un completo sistema de generación de reportes en PDF a tu proyecto residencial. Aquí está todo lo que se ha implementado:

---

## 🎯 Características Principales

### 1️⃣ **Reportes de Residentes**

#### Opciones disponibles:
- **Reporte General**: Descarga PDF con TODOS los residentes
- **Reporte Individual**: Descarga PDF de un residente específico
- **Vista Previa**: Visualiza la tabla en HTML antes de descargar

#### Datos incluidos:
✓ Nombre completo
✓ Número de cédula
✓ Teléfono/Celular
✓ Torre donde reside
✓ Número de apartamento
✓ Fecha de registro

---

### 2️⃣ **Reportes de Visitantes**

#### Opciones disponibles:
- **Reporte General**: Descarga PDF con TODOS los visitantes
- **Reporte Individual**: Descarga PDF de un visitante específico
- **Reporte por Fechas**: Filtra por rango de fechas específicas
- **Vista Previa**: Visualiza la tabla en HTML antes de descargar

#### Datos incluidos:
✓ Nombre completo
✓ Número de cédula
✓ Torre visitada
✓ Apartamento visitado
✓ Fecha y hora de ingreso
✓ Fecha y hora de salida
✓ Duración de la visita (calculada en horas)

---

## 📂 Archivos Creados

### Controladores:
- `app/Http/Controllers/ReporteResidenteController.php`
- `app/Http/Controllers/ReporteVisitanteController.php`

### Vistas PDF:
```
resources/views/reportes/
├── residentes/
│   ├── pdf.blade.php                 (Reporte general de residentes)
│   ├── pdf-individual.blade.php      (Reporte individual de residente)
│   └── preview.blade.php             (Vista previa en HTML)
└── visitantes/
    ├── pdf.blade.php                 (Reporte general de visitantes)
    ├── pdf-individual.blade.php      (Reporte individual de visitante)
    ├── pdf-fechas.blade.php          (Reporte filtrado por fechas)
    └── preview.blade.php             (Vista previa en HTML)
```

### Rutas actualizadas:
- `routes/web.php` - Nuevas rutas de reportes agregadas

### Vistas modificadas:
- `resources/views/residentes/index.blade.php` - Botón de reporte agregado
- `resources/views/visitantes/index.blade.php` - Botón de reporte agregado
- `resources/views/dashboard.blade.php` - Acceso a reportes desde el dashboard

---

## 🚀 Cómo Usar

### En el Sistema Web:

1. **Desde el Dashboard:**
   - Ve a "📊 Reportes PDF"
   - Haz clic en "Reporte Residentes" o "Reporte Visitantes"

2. **Desde los módulos:**
   - En "Residentes": Botón azul "Reporte PDF" en la barra superior
   - En "Visitantes": Botón azul "Reporte PDF" en la barra superior

3. **Descargar individual:**
   - En cada fila de la tabla hay un botón de descarga PDF
   - Descarga rápidamente el PDF de ese registro específico

### URLs directas (para desarrolladores):

```
# Residentes
GET /reportes/residentes/preview
GET /reportes/residentes/descargar
GET /reportes/residentes/descargar/{id}

# Visitantes
GET /reportes/visitantes/preview
GET /reportes/visitantes/descargar
GET /reportes/visitantes/descargar/{id}
GET /reportes/visitantes/descargar-por-fechas?fecha_inicio=2025-01-01&fecha_fin=2025-12-31
```

---

## ⚙️ Instalación del Paquete DOMPDF

**IMPORTANTE:** Antes de usar los reportes, debes instalar el paquete de generación PDF:

```bash
composer require barryvdh/laravel-dompdf
```

Opcionalmente, publica la configuración:

```bash
php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"
```

---

## 📋 Detalles Técnicos

### Controlador ReporteResidenteController:
- `generarReportePDF()` - Genera PDF con todos los residentes
- `previewReportePDF()` - Muestra vista previa en HTML
- `generarReporteIndividualPDF($residente)` - Genera PDF individual

### Controlador ReporteVisitanteController:
- `generarReportePDF()` - Genera PDF con todos los visitantes
- `previewReportePDF()` - Muestra vista previa en HTML
- `generarReporteIndividualPDF($visitante)` - Genera PDF individual
- `generarReportePorFechasPDF()` - Genera PDF filtrado por fechas

### Relaciones utilizadas:
- Residente → Apartamento → Torre
- Visitante → Apartamento → Torre

---

## 🎨 Características de Diseño

✓ **Encabezados profesionales** con el nombre del reporte
✓ **Timestamp** de cuándo se generó el PDF
✓ **Tabla formateada** con estilos modernos
✓ **Colores consistentes** con la paleta del proyecto
✓ **Información calculada** (duración de visitas, totales)
✓ **Datos ordenados** (visitantes por fecha más reciente)
✓ **Responsividad** en las vistas HTML de previa

---

## 📝 Notas Importantes

1. Los PDFs se descargan con nombre automático incluyendo fecha y hora
2. Los reportes individuales usan el número de cédula como identificador
3. Las vistas HTML de previa permiten revisar antes de descargar
4. Los datos se cargan con relaciones para mostrar Torre y Apartamento
5. Se calcula automáticamente la duración de las visitas en horas y minutos

---

## 🔒 Protección

Todas las rutas de reportes están protegidas con:
```php
Route::middleware(['auth'])->group(function () {
    // Rutas de reportes
});
```

Solo usuarios autenticados pueden generar reportes.

---

## 📞 Soporte

Si encuentras errores al generar PDFs:

1. Verifica que `barryvdh/laravel-dompdf` esté instalado
2. Asegúrate de que la carpeta `storage` tenga permisos de escritura
3. Aumenta el límite de memoria en `php.ini` si los PDFs son muy grandes
4. Consulta `REPORTES_PDF_CONFIG.md` para más detalles de configuración

---

¡El sistema de reportes está completamente funcional y listo para usar! 🎉
