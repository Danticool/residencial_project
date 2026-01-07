# 👥 MÓDULO DE USUARIOS Y SISTEMA DE ROLES

## ✨ Lo Nuevo

Se ha implementado un **sistema completo de gestión de usuarios** con **roles (Admin y Usuario)** en tu proyecto residencial.

---

## 🎯 CARACTERÍSTICAS PRINCIPALES

### 1. **Sistema de Roles**
- ✅ **Admin**: Acceso completo a todas las funciones
- ✅ **Usuario**: Acceso limitado (solo lectura de módulos principales)

### 2. **Gestión de Usuarios (CRUD)**
- ✅ Crear nuevos usuarios
- ✅ Ver detalles de usuarios
- ✅ Editar información de usuarios
- ✅ Cambiar roles de usuarios
- ✅ Eliminar usuarios
- ✅ Listar todos los usuarios (solo admin)

### 3. **Registro Automático**
- ✅ Los nuevos usuarios se registran con rol "user" por defecto
- ✅ Solo admin puede crear usuarios con rol "admin"

---

## 📦 ARCHIVOS CREADOS

### Controladores (1):
- `app/Http/Controllers/UsuarioController.php` - Gestión CRUD de usuarios

### Vistas (4):
- `resources/views/usuarios/index.blade.php` - Lista de usuarios
- `resources/views/usuarios/create.blade.php` - Crear usuario
- `resources/views/usuarios/edit.blade.php` - Editar usuario
- `resources/views/usuarios/show.blade.php` - Detalle de usuario

### Base de Datos:
- `database/migrations/2025_11_11_000000_add_role_to_users_table.php` - Migración para agregar roles
- `database/seeders/AdminUserSeeder.php` - Seeder para crear usuario admin

### Actualizaciones:
- `app/Models/User.php` - Métodos de roles agregados
- `database/seeders/DatabaseSeeder.php` - Incluye el seeder de admin
- `routes/web.php` - Rutas para gestión de usuarios
- `resources/views/layouts/app.blade.php` - Menú actualizado
- `resources/views/dashboard.blade.php` - Dashboard actualizado
- `app/Http/Controllers/Auth/RegisterController.php` - Asigna rol "user" por defecto

---

## 🔑 CREDENCIALES ADMIN

**Después de ejecutar las migraciones y seeders:**

```
Email:    admin@residencial.com
Password: admin123456
Rol:      Administrador
```

---

## 🚀 PASOS PARA ACTIVAR

### 1. **Ejecutar la migración:**
```bash
php artisan migrate
```

### 2. **Ejecutar el seeder:**
```bash
php artisan db:seed --class=AdminUserSeeder
```

O si deseas ejecutar todos los seeders:
```bash
php artisan db:seed
```

### 3. **¡Listo!**
Ahora puedes acceder con:
- **Admin:** admin@residencial.com / admin123456
- **Usuario:** Cualquier usuario que se registre

---

## 🎯 FUNCIONALIDADES POR ROL

### 👨‍💼 ADMINISTRADOR (admin)

✅ **Todos los módulos:**
- Torres (crear, editar, eliminar)
- Apartamentos (crear, editar, eliminar)
- Residentes (crear, editar, eliminar)
- Visitantes (crear, editar, eliminar)
- **Usuarios (crear, editar, eliminar)** ← Único módulo exclusivo

✅ **Acciones especiales:**
- Gestionar roles de otros usuarios
- Crear nuevos usuarios admin
- Ver lista completa de usuarios
- Cambiar contraseña de cualquier usuario
- Eliminar cuentas de usuarios

---

### 👤 USUARIO REGULAR (user)

✅ **Acceso a módulos:**
- Torres (lectura)
- Apartamentos (lectura)
- Residentes (lectura)
- Visitantes (lectura)
- Reportes PDF (lectura)

❌ **Sin acceso a:**
- Gestión de usuarios
- Cambiar roles
- Eliminar datos

---

## 📋 MÉTODOS DEL MODELO USER

Se han agregado métodos útiles al modelo User:

```php
// Verificar si es administrador
$user->isAdmin(); // true o false

// Verificar si es usuario regular
$user->isUser(); // true o false

// Obtener nombre del rol en español
$user->getRoleNameAttribute(); // "Administrador" o "Usuario"
```

---

## 🔒 PROTECCIÓN

✅ **Controlador UsuarioController:**
- Solo admins pueden acceder a `/usuarios`
- Solo admins pueden crear, editar o eliminar usuarios
- Un admin no puede eliminarse a sí mismo
- Validación completa de datos

✅ **Middlewares aplicados:**
- Autenticación requerida para todas las rutas de usuarios
- Control de acceso basado en roles

---

## 📊 BASE DE DATOS

### Campo agregado a tabla `users`:
```sql
role ENUM('user', 'admin') DEFAULT 'user'
```

### Ejemplo de registros:
```
| id | name              | email                      | role  |
|----|-------------------|----------------------------|-------|
| 1  | Administrador     | admin@residencial.com      | admin |
| 2  | Juan Pérez        | juan@ejemplo.com           | user  |
| 3  | María García      | maria@ejemplo.com          | user  |
```

---

## 🎨 INTERFAZ

### Dashboard Mejorado:
- Muestra el rol del usuario en la bienvenida
- Acceso a "👥 Usuarios" solo para admins
- Sección destacada con borde rojo para módulo de usuarios

### Barra de Navegación:
- Menú "👥 Usuarios" visible solo para admins
- Enlace en rojo para identificar función administrativa

### Tabla de Usuarios:
- Listado completo de usuarios
- Badges de color para diferenciar roles (rojo=admin, azul=usuario)
- Fechas de registro formateadas
- Acciones rápidas (ver, editar, eliminar)

---

## 🔄 FLUJO DE TRABAJO

### Registro de nuevo usuario:
```
1. Usuario accede a /register
2. Completa formulario
3. Sistema asigna rol "user" automáticamente
4. Usuario es redirigido al dashboard
5. Admin puede cambiar su rol si es necesario
```

### Creación de usuario por admin:
```
1. Admin accede a /usuarios
2. Haz clic en "Nuevo Usuario"
3. Completa datos incluyendo rol
4. Usuario recibe confirmación
5. Usuario puede iniciar sesión
```

### Edición de usuario:
```
1. Admin accede a /usuarios
2. Haz clic en editar del usuario
3. Modifica datos/rol/contraseña
4. Cambios se guardan
5. Usuario recibe notificación (opcional)
```

---

## 🚫 RESTRICCIONES

| Acción | Admin | Usuario |
|--------|-------|---------|
| Ver usuarios | ✅ | ❌ |
| Crear usuario | ✅ | ❌ |
| Editar usuario | ✅ | ❌ |
| Cambiar rol | ✅ | ❌ |
| Eliminar usuario | ✅ | ❌ |
| Ver módulos principales | ✅ | ✅ |
| Crear datos en módulos | ✅ | ✅ |
| Editar datos | ✅ | ✅ |
| Eliminar datos | ✅ | ✅ |
| Descargar reportes | ✅ | ✅ |

---

## 🎯 CASOS DE USO

### Caso 1: Crear un nuevo administrador
```
1. Inicia sesión como admin
2. Ve a Usuarios → Nuevo Usuario
3. Completa formulario con rol "Administrador"
4. El nuevo admin puede acceder al módulo de usuarios
```

### Caso 2: Cambiar rol de usuario a admin
```
1. Admin accede a Usuarios
2. Busca el usuario en la tabla
3. Hace clic en "Editar"
4. Cambia rol de "Usuario" a "Administrador"
5. Guarda cambios
```

### Caso 3: Usuario se registra por si solo
```
1. Usuario accede a /register
2. Completa el formulario
3. Recibe rol "user" automáticamente
4. Admin puede cambiar su rol después
```

---

## 📝 VALIDACIONES

### En creación/edición:
- ✅ Nombre requerido (máx 255 caracteres)
- ✅ Email requerido (debe ser único, formato válido)
- ✅ Contraseña requerida (mínimo 8 caracteres)
- ✅ Rol requerido (solo "user" o "admin")
- ✅ Confirmación de contraseña
- ✅ Validación de email único

---

## 🛡️ SEGURIDAD

- ✅ Contraseñas hasheadas con BCrypt
- ✅ Validación CSRF en formularios
- ✅ Control de acceso basado en roles
- ✅ No se puede eliminar el propio usuario
- ✅ Emails únicos en la base de datos
- ✅ Middleware de autenticación obligatorio

---

## 📞 SOPORTE

Para cambiar las credenciales del admin:
1. Accede a base de datos
2. Busca registro con email `admin@residencial.com`
3. Actualiza los datos deseados

Para resetear la contraseña del admin:
```bash
php artisan tinker
# En la consola:
$user = App\Models\User::where('email', 'admin@residencial.com')->first();
$user->password = Hash::make('nuevacontraseña');
$user->save();
```

---

**¡Sistema de roles completamente implementado y operativo! 🎉**
