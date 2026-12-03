# Inventario Tienda

Sistema web de inventario para controlar los productos de una tienda, administrar existencias y registrar movimientos de mercancía.

Desarrollado con **PHP, Laravel 12, Laravel Breeze, Blade, Tailwind CSS y MariaDB/MySQL**.

## 1. Funcionalidades

- Agregar y consultar productos.
- Controlar existencias y alertas de stock bajo.
- Registrar entradas y salidas de inventario.
- Consultar el historial de movimientos.
- Administrar usuarios y roles.
- Controlar permisos según el perfil.

## 2. Roles y permisos

| Acción | Empleado | Jefe | Administrador |
|---|:---:|:---:|:---:|
| Consultar productos | ✔ | ✔ | ✔ |
| Agregar productos | ✔ | ✔ | ✔ |
| Editar productos | ✘ | ✔ | ✔ |
| Registrar entradas | ✔ | ✔ | ✔ |
| Registrar salidas | ✘ | ✔ | ✔ |
| Administrar empleados | ✘ | ✔ | ✔ |
| Administrar jefes | ✘ | ✘ | ✔ |

El administrador inicial se crea mediante un seeder. Los usuarios Jefe y Empleado se crean desde el módulo de administración de usuarios.

## 3. Tecnologías utilizadas

- PHP.
- Laravel 12.
- MariaDB/MySQL.
- Laravel Breeze.
- Blade.
- Tailwind CSS.
- JavaScript y Vite.

## 4. Estructura del proyecto

- `app/Models`: modelos del sistema.
- `app/Http/Controllers`: controladores.
- `app/Policies`: permisos por rol.
- `app/Services`: lógica del inventario.
- `database/migrations`: estructura de la base de datos.
- `database/seeders`: datos iniciales.
- `resources/views`: interfaz del sistema.
- `routes`: rutas de la aplicación.

## 5. Instalación y ejecución

Clonar el repositorio, instalar las dependencias, configurar `.env` con la conexión a MariaDB/MySQL y crear la base de datos `inventario_tienda`.

```bash
composer install
npm install
php artisan key:generate
php artisan migrate
php artisan db:seed --class=InitialAdminSeeder
npm run build
php artisan serve
```

Abrir el proyecto en `http://127.0.0.1:8000`.

## 6. Seguridad y permisos

El sistema utiliza autenticación, contraseñas protegidas y permisos mediante Policies y Gates. Las operaciones de inventario utilizan transacciones para mantener la integridad de las existencias.

## 7. Autor y repositorio

**Proyecto:** Inventario Tienda

**Repositorio:** [gestion-de-inventario](https://github.com/estebanvalcarcel6909/gestion-de-inventario.git)