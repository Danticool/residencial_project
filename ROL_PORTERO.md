# Rol Portero/Vigilante - Guía de Implementación

## Resumen
Se ha agregado un nuevo rol llamado **"portero"** (o **"vigilante"**) al sistema residencial. Este rol permite a los usuarios porteros o vigilantes acceder a funcionalidades limitadas del sistema.

## Cambios Realizados

### 1. **Migración de Base de Datos**
- Archivo: `database/migrations/2025_11_24_000000_add_portero_role_to_users_table.php`
- Acción: Agrega el rol `'portero'` al enum de la columna `role` en la tabla `users`
- Roles disponibles: `'user'`, `'admin'`, `'portero'`

### 2. **Modelo User**
- Archivo: `app/Models/User.php`
- Cambios:
  - Agregado método `isPortero()` para verificar si el usuario es portero
  - Actualizado `getRoleNameAttribute()` para mostrar "Portero/Vigilante" en español

### 3. **Middleware de Autorización**
- Archivo: `app/Http/Middleware/CheckPorteroPermissions.php`
- Función: Valida que los porteros solo accedan a las rutas permitidas
- Rutas permitidas para portero:
  - `visitantes.index` - Ver listado de visitantes
  - `visitantes.create` - Crear nuevo visitante
  - `visitantes.store` - Guardar nuevo visitante
  - `residentes.index` - Ver listado de residentes
- Rutas denegadas para portero: Torres, Apartamentos, Residentes (crear/editar/eliminar), Usuarios, Reportes

### 4. **Controlador VisitanteController**
- Archivo: `app/Http/Controllers/VisitanteController.php`
- Cambios:
  - `edit()` - Portero no puede editar visitantes (error 403)
  - `update()` - Portero no puede actualizar visitantes (error 403)
  - `destroy()` - Portero no puede eliminar visitantes (error 403)
  - `create()` y `store()` - Sin cambios (portero CAN crear)

### 5. **Controlador ResidenteController**
- Archivo: `app/Http/Controllers/ResidenteController.php`
- Cambios:
  - `create()` - Portero no puede crear residentes (error 403)
  - `store()` - Portero no puede guardar residentes (error 403)
  - `edit()` - Portero no puede editar residentes (error 403)
  - `update()` - Portero no puede actualizar residentes (error 403)
  - `destroy()` - Portero no puede eliminar residentes (error 403)
  - `index()` - Sin cambios (portero CAN ver residentes)

### 6. **Rutas Web**
- Archivo: `routes/web.php`
- Cambios: Se agregó middleware `'check.portero.permissions'` a todas las rutas protegidas

### 7. **Bootstrap App**
- Archivo: `bootstrap/app.php`
- Cambios: Se registró el alias del middleware `'check.portero.permissions'`

## Permisos del Portero/Vigilante

| Acción | Visitantes | Residentes | Torres | Apartamentos | Usuarios | Reportes | Dashboard |
|--------|-----------|-----------|--------|-------------|---------|----------|-----------|
| Ver (index) | ✅ | ✅ | ❌ | ❌ | ❌ | ❌ | ✅ |
| Ver detalles (show) | ✅ | ✅ | ❌ | ❌ | ❌ | ❌ | - |
| Crear (create/store) | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ | - |
| Editar (edit/update) | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | - |
| Eliminar (destroy) | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | - |

## Cómo Crear un Usuario Portero

1. Accede al panel de administración
2. Ve a la sección "Usuarios"
3. Crea un nuevo usuario
4. En el campo "Rol", selecciona **"Portero"**
5. Guarda el usuario

## Flujo de Autorización

```
Usuario intenta acceder a ruta protegida
    ↓
Middleware 'auth' valida que esté logueado
    ↓
Middleware 'check.portero.permissions' valida permisos
    ├─ Si es admin → Acceso permitido ✅
    ├─ Si es portero → Valida ruta contra lista de permitidas
    │   ├─ Si está en lista → Acceso permitido ✅
    │   └─ Si NO está en lista → Error 403 ❌
    └─ Si es user → Acceso permitido a todas las rutas ✅
```

## Validaciones Adicionales en Controladores

Además del middleware de rutas, cada controlador realiza validaciones adicionales:
- El `VisitanteController` valida al intentar editar o eliminar
- El `ResidenteController` valida al intentar crear, editar o eliminar

Esta arquitectura en dos niveles garantiza máxima seguridad.

## Próximas Mejoras (Opcionales)

1. Agregar notificaciones cuando un portero registra un visitante
2. Crear un dashboard específico para porteros
3. Agregar logs de auditoría para acciones de porteros
4. Permitir que porteros vean solo visitantes para su torre/bloque específico
5. Crear una interfaz mejorada para el registro rápido de visitantes

## Actualizaciones v2.0 (24 de Noviembre de 2025)

Se realizaron los siguientes cambios para mejorar la experiencia del portero:

1. **Dashboard Accesible**: El portero ahora tiene acceso al dashboard inicial del sistema
   - Ruta `dashboard` agregada a las rutas permitidas
   - Se ocultaron torres, apartamentos y reportes en la vista del dashboard para porteros
   - Se muestran solo los módulos permitidos: Residentes y Visitantes

2. **Vistas de Detalle**: Se agregaron métodos `show()` en ambos controladores
   - VisitanteController: Permite ver detalles completos de un visitante
   - ResidenteController: Permite ver detalles completos de un residente
   - Nuevas vistas: `visitantes/show.blade.php` y `residentes/show.blade.php`

3. **Rutas Permitidas Actualizadas**:
   - `dashboard` - Acceso al panel principal
   - `visitantes.show` - Ver detalles de visitante
   - `residentes.show` - Ver detalles de residente
   - Se mantienen las restricciones anteriores para editar y eliminar

4. **Experiencia Mejorada**:
   - El portero ve un dashboard limpio sin opciones que no puede usar
   - Puede ver detalles completos de visitantes y residentes
   - El flujo de trabajo es más intuitivo para el rol portero

## Ejecutar la Migración

```bash
php artisan migrate
```

Esto ejecutará automáticamente la nueva migración que agrega el rol 'portero' a la base de datos.
