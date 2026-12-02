# Gestión de Biblioteca (Laravel 11)

Aplicación web desarrollada con **Laravel 11**, **MySQL** y **Bootstrap 5** para la administración del catálogo de autores y libros de una biblioteca de barrio.

---

## 1. Requisitos previos

- PHP >= 8.2 (entorno probado con PHP 8.4)
- Composer
- MySQL / MariaDB
- Servidor web (Apache o Nginx)

---

## 2. Guía paso a paso de construcción del proyecto

Resumen de los pasos realizados para levantar y programar la aplicación desde cero:

### Paso 1: Creación del proyecto y configuración de MySQL

1. **Crear el proyecto Laravel:**
   ```bash
   composer create-project laravel/laravel biblioteca
   cd biblioteca
   ```

2. **Crear la base de datos y el usuario exclusivo en MySQL:**
   ```sql
   CREATE DATABASE biblioteca CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER 'biblioteca_user'@'localhost' IDENTIFIED BY 'biblioteca123';
   GRANT ALL PRIVILEGES ON biblioteca.* TO 'biblioteca_user'@'localhost';
   FLUSH PRIVILEGES;
   ```

3. **Configurar `.env` (idioma español, conexión MySQL y credenciales del administrador):**
   ```env
   APP_LOCALE=es
   APP_FALLBACK_LOCALE=es

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=biblioteca
   DB_USERNAME=biblioteca_user
   DB_PASSWORD=biblioteca123

   ADMIN_NAME=Administrador
   ADMIN_EMAIL=admin@biblioteca.local
   ADMIN_PASSWORD=admin1234
   ```

### Paso 2: Autenticación, roles y usuario administrador

1. **Instalar el sistema de autenticación base con `laravel/ui`:**
   ```bash
   composer require laravel/ui
   php artisan ui bootstrap --auth
   ```

2. **Añadir el campo `role` a los usuarios:**
   - Creación de la migración `database/migrations/XXXX_add_role_to_users_table.php` (`$table->string('role', 20)->default('lector')->after('password');`).
   - Inclusión de `'role'` en `#[Fillable]` dentro de `app/Models/User.php`.

3. **Crear el seeder del administrador:**
   ```bash
   php artisan make:seeder AdminUserSeeder
   ```
   - Configurado en `database/seeders/AdminUserSeeder.php` (leyendo `ADMIN_NAME`, `ADMIN_EMAIL` y `ADMIN_PASSWORD` desde `env()`) e invocado desde `database/seeders/DatabaseSeeder.php`.
   - Ejecución de migraciones y seeders:
     ```bash
     php artisan migrate --seed
     ```

4. **Restringir el registro y redirigir tras login:**
   - En `routes/web.php`: `Auth::routes(['register' => false, 'reset' => false, 'verify' => false]);`.
   - En `app/Http/Controllers/Auth/LoginController.php`: `protected $redirectTo = '/admin';`.

### Paso 3: Modelo de datos (`Autor` y `Libro`)

1. **Generar modelos, migraciones y controladores de recursos:**
   ```bash
   php artisan make:model Autor -mcr
   php artisan make:model Libro -mcr
   ```

2. **Migraciones y restricciones:**
   - `database/migrations/XXXX_create_autors_table.php`: `nombre` (100), `apellidos` (150), `nacionalidad` (60, nullable), `fecha_nacimiento` (date, nullable) y clave única compuesta `$table->unique(['nombre', 'apellidos'])`.
   - `database/migrations/XXXX_create_libros_table.php`: `autor_id` (`foreignId` con `constrained('autors')->onDelete('restrict')`), `titulo` (200), `isbn` (13, unique), `anio_publicacion` (`unsignedSmallInteger`), `paginas` (`unsignedSmallInteger`, nullable) y `sinopsis` (`text`, nullable).
   - Ejecución: `php artisan migrate`.

3. **Modelos Eloquent:**
   - `app/Models/Autor.php`: atributos `#[Fillable]` y relación `libros(): HasMany`.
   - `app/Models/Libro.php`: atributos `#[Fillable]` y relación `autor(): BelongsTo`.

### Paso 4: Seguridad (Middleware) y Controladores

1. **Middleware de administración:**
   ```bash
   php artisan make:middleware AdminMiddleware
   ```
   - `app/Http/Middleware/AdminMiddleware.php`: comprueba `$request->user()->role === 'admin'` y lanza `abort(403)` en caso contrario.
   - Registrado en `bootstrap/app.php` bajo el alias `'admin' => AdminMiddleware::class`.

2. **Controladores creados y programados:**
   ```bash
   php artisan make:controller MainController
   php artisan make:controller AdminController
   ```
   - `app/Http/Controllers/MainController.php`: muestra la portada (`index`).
   - `app/Http/Controllers/AdminController.php`: calcula `Autor::count()` y `Libro::count()` para el panel resumen.
   - `app/Http/Controllers/AutorController.php`: métodos `index`, `create` y `store` con validación de unicidad combinada (`Rule::unique('autors')`), mensajes en español y captura de excepciones (`QueryException` y `Throwable`).
   - `app/Http/Controllers/LibroController.php`: métodos `index` (con carga ansiosa `Libro::with('autor')`), `create` y `store` con validación de ISBN (10 o 13 dígitos), año dinámico (`1000` hasta `date('Y')`), mensajes en español y captura de excepciones (`QueryException` y `Throwable`).

### Paso 5: Vistas en Blade con Bootstrap 5

Estructura creada dentro de `resources/views/`:

- `layouts/app.blade.php`: plantilla base con Bootstrap 5 (CDN), barra de navegación dinámica según autenticación/rol y contenedor principal.
- `partials/alerts.blade.php`: vista parcial para mensajes flash de sesión (`success` y `error`).
- `index.blade.php`: portada pública con acceso al login o al panel de administración.
- `admin/index.blade.php`: panel principal con tarjetas de conteo de autores y libros y accesos directos.
- `autor/index.blade.php` y `autor/create.blade.php`: listado tabular y formulario de alta de autores con `old()` y `@error`.
- `libro/index.blade.php` y `libro/create.blade.php`: listado tabular con el autor asociado y formulario de alta de libros (incluyendo aviso con enlace directo a crear autor si aún no existen autores registrados).

---

## 3. Estructura de archivos principales del proyecto

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── AdminController.php
│   │   ├── AutorController.php
│   │   ├── LibroController.php
│   │   └── MainController.php
│   └── Middleware/
│       └── AdminMiddleware.php
└── Models/
    ├── Autor.php
    ├── Libro.php
    └── User.php
bootstrap/
└── app.php
database/
├── migrations/
│   ├── xxxx_add_role_to_users_table.php
│   ├── xxxx_create_autors_table.php
│   └── xxxx_create_libros_table.php
└── seeders/
    ├── AdminUserSeeder.php
    └── DatabaseSeeder.php
resources/views/
├── admin/
│   └── index.blade.php
├── autor/
│   ├── create.blade.php
│   └── index.blade.php
├── layouts/
│   └── app.blade.php
├── libro/
│   ├── create.blade.php
│   └── index.blade.php
├── partials/
│   └── alerts.blade.php
└── index.blade.php
routes/
└── web.php
```

---

## 4. Estructura de rutas

| Método | Ruta | Nombre | Middleware | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| GET | `/` | `index` | Público | Portada de bienvenida |
| GET / POST | `/login` | `login` | `guest` | Formulario y envío de inicio de sesión |
| POST | `/logout` | `logout` | `auth` | Cierre de sesión |
| GET | `/admin` | `admin.index` | `auth`, `admin` | Panel de administración con contadores |
| GET | `/autor` | `autor.index` | `auth`, `admin` | Listado de autores registrados |
| GET | `/autor/create` | `autor.create` | `auth`, `admin` | Formulario de alta de autor |
| POST | `/autor` | `autor.store` | `auth`, `admin` | Validación y guardado de autor |
| GET | `/libro` | `libro.index` | `auth`, `admin` | Listado de libros con su autor |
| GET | `/libro/create` | `libro.create` | `auth`, `admin` | Formulario de alta de libro |
| POST | `/libro` | `libro.store` | `auth`, `admin` | Validación y guardado de libro |

---

## 5. Despliegue desde este repositorio

Si se clona este repositorio en otro servidor:

```bash
git clone <URL_DE_TU_REPOSITORIO>
cd biblioteca
composer install
cp .env.example .env
php artisan key:generate
# Configurar credenciales de MySQL y ADMIN_* en .env
php artisan migrate --seed
sudo chown -R $USER:www-data .
sudo chmod -R 775 storage bootstrap/cache
```

- **URL de acceso:** `/login`
- **Credenciales por defecto:** `admin@biblioteca.local` / `admin1234`
