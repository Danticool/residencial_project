# 🚀 COMANDOS RÁPIDOS - INSTALACIÓN Y USO

## ⚡ Instalación del Sistema de Reportes

### Paso 1: Instalar el paquete DOMPDF
```bash
composer require barryvdh/laravel-dompdf
```

### Paso 2: Publicar la configuración (opcional)
```bash
php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"
```

### Paso 3: Verificar que todo esté funcionando
```bash
php artisan migrate  # Si no lo has hecho
```

---

## 📱 URLs para Acceder a los Reportes

### Reportes de Residentes:
```
http://localhost/reportes/residentes/preview
http://localhost/reportes/residentes/descargar
http://localhost/reportes/residentes/descargar/1
```

### Reportes de Visitantes:
```
http://localhost/reportes/visitantes/preview
http://localhost/reportes/visitantes/descargar
http://localhost/reportes/visitantes/descargar/1
http://localhost/reportes/visitantes/descargar-por-fechas?fecha_inicio=2025-01-01&fecha_fin=2025-12-31
```

---

## 🧹 Solución de Problemas

### Si tienes error: "Class 'Barryvdh\DomPDF\Facade\Pdf' not found"

**Solución:**
```bash
composer require barryvdh/laravel-dompdf
composer dump-autoload
php artisan config:clear
php artisan cache:clear
```

### Si tienes problemas de permisos:
```bash
chmod -R 775 storage/
chmod -R 775 bootstrap/cache/
```

### Si los PDFs no se generan (error de memoria):
Aumenta el límite de memoria en `php.ini`:
```ini
memory_limit = 256M
```
O en `.env`:
```
APP_MEMORY_LIMIT=256M
```

---

## 🧪 Pruebas Rápidas

### Generar datos de prueba (con Tinker):
```bash
php artisan tinker
```

Luego en la consola de Tinker:
```php
// Crear residentes de prueba
for($i=1; $i<=5; $i++) {
    \App\Models\Residente::create([
        'nombre' => 'Residente ' . $i,
        'cedula' => '123456' . str_pad($i, 2, '0', STR_PAD_LEFT),
        'celular' => '300' . rand(1000000, 9999999),
        'apartamento_id' => 1
    ]);
}

// Crear visitantes de prueba
for($i=1; $i<=5; $i++) {
    \App\Models\Visitante::create([
        'nombre' => 'Visitante ' . $i,
        'cedula' => '654321' . str_pad($i, 2, '0', STR_PAD_LEFT),
        'fecha_ingreso' => now()->subDays(rand(0, 30)),
        'fecha_salida' => now()->subDays(rand(0, 30))->addHours(rand(1, 8)),
        'apartamento_id' => 1
    ]);
}

exit
```

---

## 📦 Dependencias Instaladas

```
barryvdh/laravel-dompdf
```

Este paquete incluye:
- **dompdf**: Generador de PDFs basado en HTML/CSS
- **php-font-lib**: Soporte para fuentes en PDFs
- **php-svg-lib**: Soporte para SVG en PDFs

---

## 🔄 Actualizar el Proyecto

Si necesitas actualizar a la última versión del paquete:
```bash
composer update barryvdh/laravel-dompdf
```

---

## 📊 Configuración Avanzada (Opcional)

Crear archivo `config/dompdf.php`:
```bash
php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider" --tag=config
```

Editar el archivo para personalizar:
- Tamaño de papel
- Orientación (portrait/landscape)
- Resolución DPI
- Cachés de fuentes

---

## 🎨 Personalizar Estilos de PDF

Los PDFs se generan desde las vistas en:
```
resources/views/reportes/
```

Para cambiar estilos:
1. Abre `pdf.blade.php` o `pdf-individual.blade.php`
2. Modifica el CSS dentro de las etiquetas `<style>`
3. Los cambios se aplicarán al siguiente PDF generado

Ejemplo - Cambiar color principal:
```css
/* Busca esta línea: */
background-color: #06b6d4;  /* Cyan */

/* Cámbialo por: */
background-color: #ff0000;  /* Rojo */
```

---

## 📝 Archivos Principales

### Controladores:
- `app/Http/Controllers/ReporteResidenteController.php`
- `app/Http/Controllers/ReporteVisitanteController.php`

### Rutas:
- `routes/web.php` (busca sección "Rutas de Reportes")

### Vistas:
- `resources/views/reportes/` (todas las plantillas PDF)

---

## 🔍 Verificar la Instalación

Ejecuta estos comandos para verificar:

```bash
# Ver si el paquete está instalado
composer show barryvdh/laravel-dompdf

# Ver si las rutas están registradas
php artisan route:list | grep reportes

# Ver si los controladores existen
ls app/Http/Controllers/Reporte*
```

---

## 📞 Comandos de Mantenimiento

```bash
# Limpiar caché de configuración
php artisan config:clear

# Limpiar caché de aplicación
php artisan cache:clear

# Limpiar caché de vistas
php artisan view:clear

# Limpiar todo
php artisan optimize:clear
```

---

## ✅ Checklist de Instalación

- [ ] Instalé `barryvdh/laravel-dompdf`
- [ ] Ejecuté `composer dump-autoload`
- [ ] Publiqué la configuración (opcional)
- [ ] Accedí a `/reportes/residentes/preview`
- [ ] Descargué un PDF de prueba
- [ ] Los datos se muestran correctamente
- [ ] Probé reportes individuales
- [ ] Probé con datos reales del sistema

---

## 🎉 ¡Todo Listo!

Una vez completada la instalación, tendrás:

✅ Reporte general de residentes en PDF
✅ Reporte individual de residentes en PDF
✅ Reporte general de visitantes en PDF
✅ Reporte individual de visitantes en PDF
✅ Reporte de visitantes filtrado por fechas
✅ Vistas HTML de previa antes de descargar
✅ Botones integrados en todas las interfases
✅ Acceso desde el dashboard

---

¿Necesitas ayuda? Consulta:
- `REPORTES_README.md` - Guía de uso del usuario
- `REPORTES_PDF_CONFIG.md` - Configuración técnica

¡Que disfrutes generando reportes! 📊
