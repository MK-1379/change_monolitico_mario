# Change.org monolítico (Laravel)

Réplica de Change.org hecha con **Laravel 12** como aplicación monolítica para el módulo de Desarrollo Web en Entorno Servidor (DWES, 2º DAW): vistas Blade, autenticación con Laravel Breeze, Bootstrap 5 y estilos compilados con Vite. El diseño parte de las maquetas hechas en Diseño de Interfaces Web (DIW).

Incluye un **panel de administración** para gestionar peticiones, categorías y usuarios.

Se puede arrancar en local (por ejemplo, con XAMPP) o desplegar con **Docker** y **Docker Compose** (módulo de Despliegue de Aplicaciones Web).

## Funcionalidades

### Parte pública

- **Portada** con los temas de la base de datos y acceso al listado.
- **Listado de peticiones aceptadas**, de la más reciente a la más antigua, paginado de 4 en 4.
- **Peticiones por categoría**: filtro por tema desde la portada, el listado o cada tarjeta.
- **Detalle de una petición** con sus fotos (carrusel si tiene varias) y una etiqueta con su estado (*Aceptada* o *Pendiente*).
- **Registro, inicio y cierre de sesión** con Laravel Breeze, adaptados al diseño de la app.
- **Crear una petición** con una o varias fotos (máximo 5 MB cada una), con **previsualización** de las fotos antes de enviarla. Se crea como *pendiente* y no aparece en el listado público hasta que un administrador la acepta.
- **Editar una petición**: cambiar sus datos, quitar fotos o añadir otras, que también se previsualizan (siempre debe quedar al menos una).
- **Borrar una petición** y sus fotos, si no tiene firmas.
- **Firmar** una petición (una sola vez por usuario).
- **Mis peticiones** (todas las del usuario, en cualquier estado) y **Mis firmas**.
- **Navegación que cambia con la sesión**: nombre del usuario, enlaces privados, botón de cierre de sesión y, para los administradores, enlace al panel.
- **Mensajes de éxito y error** en todas las acciones, y página 404 propia.

### Panel de administración (`/admin`)

Solo pueden entrar los usuarios con rol de administrador. Al iniciar sesión, un administrador va directamente al panel.

- **Peticiones**: listado de todas (aceptadas y pendientes), ver, crear, editar (incluidas las fotos, la categoría y el estado), borrar y cambiar entre *aceptada* y *pendiente* con un botón. Así se aceptan las peticiones nuevas de los usuarios.
- **Categorías**: listado con el número de peticiones de cada una, ver, crear, editar y borrar.
- **Usuarios**: listado con sus peticiones creadas y firmadas, ver, editar (nombre, email y rol) y borrar.

Reglas para borrar:

- Una **petición con firmas** no se puede borrar. Al borrar una sin firmas se borran sus fotos, pero no su autor ni su categoría.
- Una **categoría con peticiones** no se puede borrar.
- Un **usuario que haya firmado o creado peticiones** no se puede borrar.
- Un administrador no puede borrarse a sí mismo ni quitarse su propio rol.

## Base de datos

| Tabla | Campos principales |
|---|---|
| `users` | `name`, `email`, `password` (Laravel Breeze) y `role` (`1` = usuario, `2` = administrador) |
| `categorias` | `nombre` |
| `peticiones` | `titulo`, `descripcion`, `destinatario`, `firmantes`, `estado` (`aceptada` o `pendiente`), `user_id`, `categoria_id` |
| `files` | `name`, `file_path`, `peticione_id` (se borran en cascada con la petición) |
| `peticione_user` | Tabla pivote de las firmas: `user_id` y `peticione_id` como clave primaria compuesta |

El campo `role` se añade con la migración `alter_table_users_change_role`. Vale `1` por defecto, así que todo el que se registra es un usuario normal. No está en el `$fillable` del modelo `User`, para que nadie pueda darse permisos de administrador enviando ese campo en un formulario. Solo lo asignan el seeder y el panel de administración.

Relaciones en los modelos:

- `Peticione` → `belongsTo` `User` (autor) y `Categoria`; `hasMany` `File`; `belongsToMany` `User` como `firmas()`.
- `User` → `hasMany` `Peticione`; `belongsToMany` `Peticione` como `firmas()`.
- `Categoria` → `hasMany` `Peticione`.

### Fotos

Las fotos se guardan con `Storage`, en el disco `public` de Laravel: los archivos van a `storage/app/public/peticiones` y en la tabla `files` solo se guarda su ruta (`peticiones/<nombre>`).

El navegador las ve en `/storage/peticiones/<nombre>` gracias al enlace simbólico `public/storage` → `storage/app/public`, que se crea con `php artisan storage:link`. En las vistas se muestran con `asset('storage/' . $file->file_path)`.

## Autorización

La app comprueba los permisos en varias capas. Ocultar un botón no basta: cualquiera podría escribir la URL a mano o enviar la petición con otra herramienta, así que el servidor también lo comprueba.

1. **Middleware `auth`** en `PeticioneController` (con `HasMiddleware`): todo exige sesión salvo el listado (`index`) y el detalle (`show`). Sin sesión, Laravel redirige al login.
2. **Middleware `admin`** (`app/Http/Middleware/Admin.php`) en todas las rutas `/admin`: si el usuario no ha iniciado sesión o no es administrador, vuelve a la portada. Está registrado con el alias `admin` en `bootstrap/app.php`.
3. **Policy `PeticionePolicy`** (`app/Policies/PeticionePolicy.php`), registrada con `Gate::policy` en `AppServiceProvider`:
   - `before()`: un administrador puede hacerlo todo.
   - `update()` y `delete()`: solo el autor de la petición.
   - `PeticioneController` la usa con `$this->authorize('update', $peticion)` en `edit`, `update` y `delete`. Para eso, el `Controller` base incluye el trait `AuthorizesRequests`.
   - La vista de detalle la usa con `@can('update', $peticion)` para mostrar los botones de editar y borrar.
4. **Reglas de negocio**: no se puede firmar dos veces la misma petición ni borrar una petición con firmas.

El rol se comprueba siempre con el método `esAdmin()` del modelo `User`, así que si cambia el criterio solo hay que tocarlo en un sitio.

## Estructura del código

Archivos principales, además de los que genera Laravel y Breeze:

| Ruta | Contenido |
|---|---|
| `routes/web.php` | Rutas públicas, de Breeze y del panel (`/admin`, con el middleware `admin`) |
| `app/Http/Controllers/PeticioneController.php` | Parte pública de las peticiones: listados, detalle, crear, editar, borrar y firmar |
| `app/Http/Controllers/CategoriaController.php` | Peticiones de una categoría |
| `app/Http/Controllers/PagesController.php` | Portada |
| `app/Http/Controllers/Admin/` | `AdminPeticionesController`, `AdminCategoriasController` y `AdminUsersController` |
| `app/Http/Middleware/Admin.php` | Deja entrar en el panel solo a los administradores |
| `app/Policies/PeticionePolicy.php` | Quién puede editar y borrar cada petición |
| `app/Models/` | `User`, `Peticione`, `Categoria` y `File`, con sus relaciones |
| `database/migrations/` | Tablas de la aplicación y la migración que añade `role` a `users` |
| `database/seeders/` | `UserSeeder`, `CategoriaSeeder` y `PeticioneSeeder` (datos de prueba sin Faker) |
| `resources/views/layouts/` | `public.blade.php` (web) y `admin.blade.php` (panel, con menú lateral) |
| `resources/views/pages/` y `resources/views/peticiones/` | Portada y vistas públicas de las peticiones (`index`, `show`, `create`, `edit`) |
| `resources/views/admin/` | Vistas del panel: `peticiones` y `categorias` (`index`, `show`, `create`, `edit`) y `users` (`index`, `show`, `edit`) |
| `public/css/` | `styles.css` (diseño de DIW) y `admin.css` (panel) |
| `public/js/preview-fotos.js` | Previsualiza las fotos elegidas en los formularios de crear y editar |

Los formularios de crear y de editar están en **vistas separadas**: cada una tiene su acción (`store` o `update`, con `@method('PUT')`), sus valores iniciales y sus reglas para las fotos (obligatorias al crear, opcionales al editar).

## Instalación

Primero, descarga el código:

```bash
git clone <url-del-repositorio>
cd change_mario_monolitic
```

Después, elige una de las dos opciones.

### Opción A: en local con XAMPP

Requisitos: PHP 8.2 o superior, Composer, Node.js y MySQL o MariaDB (por ejemplo, el de XAMPP).

1. Instala las dependencias y compila los estilos:

   ```bash
   composer install
   npm install
   npm run build
   ```

2. Crea el `.env` (`copy .env.example .env` en PowerShell) y cambia estas líneas, porque la plantilla viene preparada para Docker:

   ```env
   APP_URL=http://localhost:8000
   DB_HOST=127.0.0.1
   DB_DATABASE=change_monolitico_mario
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. Crea en phpMyAdmin una base de datos vacía con el nombre de `DB_DATABASE`.

4. Genera la clave, crea el enlace de las fotos, crea las tablas con los datos de prueba y arranca el servidor:

   ```bash
   php artisan key:generate
   php artisan storage:link
   php artisan migrate:fresh --seed
   php artisan serve
   ```

La aplicación queda disponible en **http://localhost:8000**.

### Opción B: con Docker

No hace falta tener instalado PHP, Composer, Node.js ni MySQL: todo se ejecuta en contenedores.

#### Requisitos

- Docker Desktop (o Docker Engine con Docker Compose)
- Los puertos **8001** y **3307** libres en el equipo

#### Arquitectura

| Servicio | Imagen | Función | Puerto |
|---|---|---|---|
| `app` | `mk1379/change-monolitico:v2` (construida desde `node:26-alpine` y `php:8.3-apache`) | Apache + PHP 8.3 + Laravel | `8001` → `80` |
| `db` | `mysql:8.4` | Base de datos MySQL | `127.0.0.1:3307` → `3306` |

- La imagen se construye en **dos etapas** (*multi-stage*). En la primera, Node 26 instala las dependencias (`npm ci`) y compila el CSS y el JavaScript (`npm run build`). En la segunda, la imagen de PHP y Apache copia solo la carpeta `public/build` ya compilada. La imagen final no lleva Node ni `node_modules`.
- El código se copia dentro de la imagen al construirla. **Después de cambiar el código hay que reconstruirla** con `docker compose up -d --build`.
- La aplicación se conecta a la base de datos con el nombre del servicio (`DB_HOST=db`).
- Los datos de MySQL se guardan en el volumen `datos-change-mono` y las fotos de las peticiones en el volumen `fotos-peticiones`, montado en `storage/app/public`. Así no se pierden al borrar o reconstruir los contenedores.
- `db` tiene un *healthcheck*, y `app` no arranca hasta que MySQL está lista.
- El puerto `3307` permite ver la base de datos desde tu equipo (por ejemplo, con la ventana *Database* de PhpStorm). Solo acepta conexiones desde el propio equipo (`127.0.0.1`), y se usa el 3307 para no chocar con el MySQL de XAMPP.

#### Ficheros del despliegue

| Fichero | Para qué sirve |
|---|---|
| `Dockerfile` | Construye la imagen en dos etapas: compilación de los recursos con Node y aplicación con PHP 8.3 + Apache, `pdo_mysql`, `mod_rewrite`, la carpeta `public` como raíz, dependencias de Composer sin las de desarrollo, límite de subida de 5 MB por foto, permisos de `storage` para Apache y el enlace `public/storage` (`php artisan storage:link`) |
| `compose.yaml` | Define los servicios `app` y `db`, los puertos, los volúmenes y el healthcheck |
| `.dockerignore` | Deja fuera de la imagen `vendor`, `node_modules`, `public/build`, el enlace `public/storage`, las fotos subidas en local, los `.env` y la caché generada en Windows |
| `.env.example` | Plantilla de configuración, sin contraseñas reales |

#### Pasos

1. Entra en la carpeta del proyecto y crea el `.env` a partir de la plantilla:

   ```bash
   cp .env.example .env
   ```

   En Windows (PowerShell): `copy .env.example .env`

2. Abre el `.env` y pon tus contraseñas:

   ```env
   DB_DATABASE=change_monolitico_mario
   DB_USERNAME=mario
   DB_PASSWORD=pon_una_password
   DB_ROOT_PASSWORD=pon_otra_password
   ```

   `DB_USERNAME` no puede ser `root`: la imagen de MySQL crea ese usuario aparte. Estos mismos valores los usan Laravel y el contenedor de MySQL.

3. Construye la imagen (tarda un poco más que la de la API porque también compila los estilos):

   ```bash
   docker compose build
   ```

4. Genera la clave de la aplicación y pégala en `APP_KEY=` del `.env`:

   ```bash
   docker compose run --rm app php artisan key:generate --show
   ```

5. Levanta los servicios y comprueba que `db` aparece como `healthy`:

   ```bash
   docker compose up -d
   docker compose ps
   ```

6. Crea las tablas y carga los datos de prueba (usuarios, categorías y peticiones con fotos y firmas):

   ```bash
   docker compose exec -u www-data app php artisan migrate --seed
   ```

   Si el volumen ya tenía tablas de una versión anterior, usa `migrate:fresh --seed` (borra los datos y empieza de cero).

   El `-u www-data` es importante: ejecuta el comando con el mismo usuario que Apache. Sin él, el comando se ejecuta como `root` y la carpeta de fotos que crea el seeder sería de `root`, así que la web no podría guardar las fotos que se suban después.

La aplicación queda disponible en **http://localhost:8001**.

## Uso

### Parte pública

| URL | Página |
|---|---|
| `/` | Portada con los temas |
| `/register` y `/login` | Registro e inicio de sesión (Laravel Breeze) |
| `/peticiones/index` | Listado de peticiones aceptadas |
| `/categorias/{id}/peticiones` | Peticiones de una categoría |
| `/peticiones/{id}` | Detalle de una petición (firmar, editar y borrar) |
| `/peticion/add` | Crear una petición con fotos (requiere sesión) |
| `/mispeticiones` | Mis peticiones (requiere sesión) |
| `/peticionesfirmadas` | Mis firmas (requiere sesión) |

### Panel de administración

| URL | Página |
|---|---|
| `/admin` y `/admin/peticiones/index` | Listado de peticiones |
| `/admin/peticiones/{id}` | Ficha de una petición y quién la ha firmado |
| `/admin/peticion/add` | Crear una petición |
| `/admin/peticiones/edit/{id}` | Editar una petición |
| `/admin/categorias/index` | Listado de categorías |
| `/admin/categoria/add` | Crear una categoría |
| `/admin/categorias/edit/{id}` | Editar una categoría |
| `/admin/users/index` | Listado de usuarios |
| `/admin/users/{id}` | Ficha de un usuario con sus peticiones y firmas |
| `/admin/users/edit/{id}` | Editar un usuario y su rol |

### Usuarios de prueba

Los crean los seeders, todos con la contraseña `password`:

| Usuario | Email | Rol |
|---|---|---|
| Mario | `mario@test.com` | Usuario |
| Ana | `ana@test.com` | Usuario |
| Carmen | `carmen@gmail.com` | Administrador |

Para probar la autorización: entra como `mario@test.com` y escribe `/admin` en la barra de direcciones (te devuelve a la portada), o intenta editar una petición de Ana (te lo impide la Policy). Como `carmen@gmail.com` puedes hacer las dos cosas.

## Comandos útiles de Docker

| Comando | Qué hace |
|---|---|
| `docker compose ps` | Muestra el estado de los contenedores |
| `docker compose logs app` | Muestra el log de la aplicación (añade `-f` para seguirlo en directo) |
| `docker compose exec app bash` | Abre una terminal dentro del contenedor de la aplicación |
| `docker compose exec -u www-data app php artisan ...` | Ejecuta un comando de Artisan con el usuario de Apache |
| `docker compose exec db mysql -u mario -p change_monolitico_mario` | Abre la consola de MySQL |
| `docker compose up -d --build` | Reconstruye la imagen y vuelve a levantar los servicios tras cambiar el código o los estilos |
| `docker compose down` | Para y borra los contenedores. **Los datos se conservan** en los volúmenes |
| `docker compose down -v` | Borra también los volúmenes: **se pierden la base de datos y las fotos** |

## Problemas frecuentes

| Error | Causa | Solución |
|---|---|---|
| `port is already allocated` | El puerto 8001 o el 3307 lo usa otro programa o contenedor | Para ese programa o cambia el puerto en `compose.yaml` |
| La web se ve sin estilos | No se ha copiado `public/build` | Vuelve a construir la imagen con `docker compose build` y revisa el log de la etapa `assets` |
| Los cambios en el código no se ven | El código está copiado dentro de la imagen | `docker compose up -d --build` |
| `Connection refused` al migrar | MySQL aún no está lista | Espera a que `db` salga como `healthy` en `docker compose ps` |
| MySQL no arranca y el log habla de ficheros de datos incompatibles | El volumen tiene datos de otra base de datos (por ejemplo, de MariaDB) | `docker compose down -v` y vuelve a empezar (se borran los datos) |
| Al subir fotos sale "failed to upload" | La foto pasa de 5 MB | Usa fotos más pequeñas |
| Las fotos nuevas no se ven (las del seeder sí) | La carpeta `storage/app/public/peticiones` es de `root` porque el seeder se ejecutó sin `-u www-data` | `docker compose exec app chown -R www-data:www-data storage/app/public` y vuelve a subir la foto |
| Ninguna foto se ve (en local) | Falta el enlace `public/storage` | `php artisan storage:link` |
| Un administrador no puede entrar en `/admin` | El usuario no tiene `role = 2` | Vuelve a ejecutar `php artisan db:seed --class=UserSeeder` o cambia el rol desde la base de datos |

## Autor

**Mario Díaz González** · 2º DAW · CSC Jesuitas Logroño
[GitHub](https://github.com/MK-1379) · [Portfolio](https://mk-1379.github.io)
