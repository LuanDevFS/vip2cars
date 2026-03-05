<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Evaluacion VIP2CARS - Analista Programador PHP

Este proyecto contiene la resolucion de la prueba tecnica para el puesto de **Analista Programador PHP** en **VIP2CARS**.

Incluye dos partes principales:

- **1) Modelado de BBDD de encuestas anonimas**
  - Diagrama entidad-relacion (archivo de imagen en `docs/diagrama.png`).
  - Script SQL de creacion de tablas en `docs/script.sql`.

- **2) CRUD de vehiculos y contactos (rubro automotriz VIP2CARS)**
  - Implementado con el framework **Laravel**.
  - Permite crear, listar, actualizar y eliminar vehiculos asociados a sus clientes.

### Requisitos del entorno

- **PHP**: 8.1 o superior
- **Base de datos**: MySQL o MariaDB
- **Gestor de dependencias**: Composer
- **Extensiones PHP** (habilitadas en `php.ini`):
  - `pdo_mysql`
  - `mbstring`
  - `openssl`
  - `tokenizer`
  - `xml`

### Instalacion y configuracion

1. **Clonar este repositorio**. (https://github.com/LuanDevFS/vip2cars)
2. **Instalar dependencias de PHP** con Composer:

```bash
composer install
```

3. **Preparar variables de entorno**:

- Copiar el archivo de ejemplo:

```bash
cp .env.example .env
```

- Generar la clave de aplicacion de Laravel:

```bash
php artisan key:generate
```

4. **Configurar la base de datos en `.env`**:

- Crear una base de datos vacia en MySQL, por ejemplo:

```sql
CREATE DATABASE vip2cars CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

- Editar el archivo `.env` y ajustar las siguientes variables:

```env
DB_DATABASE=vip2cars
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_password
```

### Migraciones y datos de prueba (estructura BBDD via migraciones)

Ejecutar las migraciones para crear las tablas `clientes` y `vehiculos`:

```bash
php artisan migrate
```

Opcionalmente, se pueden agregar seeders para cargar datos de ejemplo y ejecutarlos con:

```bash
php artisan db:seed
```

### Puesta en marcha (comandos)

Para levantar el servidor de desarrollo de Laravel:

```bash
php artisan serve
```

La aplicacion quedara disponible en `http://localhost:8000`.

- Ruta principal del CRUD de vehiculos: `http://localhost:8000/vehiculos`

### Estructura de la BBDD (script SQL / migraciones)

- **Tabla `clientes`**
  - `id` (PK)
  - `nombre`
  - `apellidos`
  - `documento` (unico)
  - `email` (unico)
  - `telefono`

- **Tabla `vehiculos`**
  - `id` (PK)
  - `placa` (unica)
  - `marca`
  - `modelo`
  - `anio_fabricacion`
  - `cliente_id` (FK hacia `clientes.id`)

Relaciones:

- Un cliente puede tener **muchos vehiculos** (`clientes 1 - N vehiculos`).

### Modelado de encuestas anonimas (script SQL)

El archivo `database/bbdd_encuesta.sql` contiene el **script SQL** con el modelado de un sistema de encuestas anonimas, incluyendo las tablas:

- `encuestas`
- `tipos_pregunta`
- `preguntas`
- `opciones_pregunta`
- `respuestas`
- `detalles_respuesta`

Este modelo permite definir encuestas con diferentes tipos de pregunta y registrar respuestas sin almacenar datos personales de los encuestados.

### Usuario demo

La aplicacion **no requiere autenticacion** para acceder al CRUD de vehiculos; por lo tanto, **no se define un usuario demo especifico**. Cualquier persona que levante el proyecto localmente podra ingresar directamente a `/vehiculos` y probar todas las operaciones del CRUD.

### Uso del CRUD de vehiculos

- Desde `/vehiculos` se puede:
  - Listar vehiculos con **paginacion**.
  - Buscar por **placa**, **marca** y **documento de cliente**.
  - Registrar nuevos vehiculos y clientes asociados.
  - Editar y eliminar registros existentes.

Todas las operaciones aplican **validaciones** de Laravel sobre los campos indicados en la prueba (unicidad, formatos, rangos de año, etc.).
