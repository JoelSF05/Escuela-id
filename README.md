# Escuela de Liderazgo

Prototipo de una plataforma educativa para presentar talleres, webinars y cursos relacionados con liderazgo, ciudadanía, democracia e integridad pública. Está construido como una aplicación Laravel ligera, sin base de datos ni proceso de compilación con Node.js.

## Resumen del proyecto

- **Tipo:** sitio web educativo de presentación.
- **Estado:** prototipo con datos de muestra; no es un LMS completo.
- **Contenido:** talleres en vivo, grabaciones de webinars y cursos especializados.
- **Persistencia:** el catálogo es de muestra; las cuentas de usuarios y administradores se guardan en MySQL.
- **Despliegue previsto:** alojamiento PHP en cPanel.

## Tecnologías y herramientas

| Área | Tecnología |
| --- | --- |
| Backend | PHP 8.3 o superior y Laravel 13 |
| Vistas | Blade |
| Interfaz | HTML, CSS y JavaScript nativo |
| Datos de muestra | Arreglos PHP en `config/learning.php` |
| Certificados | Dompdf para generar archivos PDF |
| Dependencias | Composer |
| Comandos de aplicación | Laravel Artisan |
| Pruebas | PHPUnit mediante `php artisan test` |
| Formato de PHP | Laravel Pint |
| Videos | YouTube; reproducción integrada con `youtube-nocookie.com` |

No se requiere Node.js, npm, Vite ni `node_modules`.

## Funcionalidades

- Página de inicio adaptable a escritorio y móvil.
- Búsqueda de talleres, webinars y cursos al enviar el formulario.
- Filtros de categoría para talleres y cursos que actualizan las tarjetas sin recargar la página.
- Galería de siete webinars. Las miniaturas se obtienen a partir de sus enlaces de YouTube y la reproducción se abre en una ventana dentro del sitio.
- Catálogo de cursos con categoría, nivel, duración, valoración y acceso con Membresía ID.
- Simulación de certificados por curso: permite ingresar el nombre y motivo y descargar un certificado PDF, sin validez oficial.
- Registro con nombre, contraseña y fecha de nacimiento; las cuentas esperan aprobación administrativa.
- Accesos y tablas separados para usuarios y administradores; cada usuario aprobado puede consultar su ID Card.
- Navegación móvil con menú desplegable y búsqueda adaptable.
- Accesos de inicio de sesión, registro y “Ser instructor” deshabilitados como indicadores de funciones futuras.

Las inscripciones, pagos, cuentas de usuario, administración del catálogo y envío de formularios no están implementados. Los datos de instructores, fechas, cupos, correo de contacto y algunos recursos gráficos son de ejemplo y deben verificarse antes de publicar.

## Identidad visual

La interfaz combina fondos oscuros con azul cerúleo (`#1B6CA8`), azul medio (`#286EA3`), azul marino (`#0E3B66`) y blanco. El escudo de la escuela se sirve desde `public/images/integridad-logo.png` y se usa también como favicon.

## Base de datos de cuentas

En phpMyAdmin, selecciona la base creada en cPanel e importa `database/cpanel-auth-schema.sql`. La aplicación necesita conexión MySQL configurada en `.env` con `DB_HOST`, `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD`.

La tabla `users` almacena nombre, hash de contraseña, fecha de nacimiento y estado de aprobación. `admins` almacena usuario y hash. No guardes contraseñas en texto plano. Para crear el primer administrador, genera un hash bcrypt en un entorno PHP de confianza y luego inserta el usuario y el hash en `admins` desde phpMyAdmin.

También se incluye una migración Laravel equivalente para entornos donde se pueda ejecutar `php artisan migrate`. Si importas el esquema SQL desde phpMyAdmin, no ejecutes esa migración sobre las mismas tablas.

## Estructura principal

```text
app/Http/Controllers/HomeController.php       Controlador de la página principal
app/Http/Controllers/AdminDashboardController.php
app/Models/User.php                           Cuentas con revisión e ID Card
app/Models/Admin.php                          Cuentas de administración
database/cpanel-auth-schema.sql               Esquema para importar desde phpMyAdmin
config/learning.php                          Categorías y datos de muestra
public/css/app.css                            Estilos responsivos
public/js/app.js                              Filtros, navegación móvil y reproductor
public/images/integridad-logo.png             Logo y favicon
resources/views/home.blade.php               Vista de inicio
resources/views/components/learning-card.blade.php
resources/views/components/webinar-card.blade.php
routes/web.php                                Ruta de inicio
tests/Feature/ExampleTest.php                 Pruebas de funcionalidades
```

## Editar el catálogo y los webinars

Modifica `config/learning.php` para cambiar categorías, talleres, webinars y cursos. Para cada webinar, actualiza el campo `video_url` con su enlace de YouTube:

```php
'video_url' => 'https://www.youtube.com/watch?v=XXXXXXXXXXX',
```

También se aceptan enlaces `youtu.be`, `/shorts/` y `/embed/`. Laravel extrae el identificador para mostrar la miniatura y abrir el reproductor. Después de modificar los datos, limpia la caché local de configuración:

```sh
php artisan config:clear
```

## Ejecución local

### Requisitos

- PHP 8.3 o superior, con las extensiones requeridas por Laravel.
- Composer.

### Instalación en Windows PowerShell

```powershell
composer install
if (!(Test-Path .env)) { Copy-Item .env.example .env }
```

En `.env`, configura `APP_ENV=local`, `APP_DEBUG=true` y `APP_URL=http://127.0.0.1:8000`. Luego genera la clave y levanta el servidor:

```powershell
php artisan key:generate
php artisan serve
```

Abre `http://127.0.0.1:8000`. El CSS, JavaScript e imágenes locales se sirven directamente desde `public/`.

## Despliegue en cPanel

1. Configura el dominio o subdominio con PHP 8.3 o superior y habilita HTTPS.
2. Mantén el código Laravel fuera de `public_html` y configura la raíz web para que apunte a la carpeta `public/` del proyecto.
3. Crea la base y el usuario MySQL desde cPanel, asígnale permisos y configura sus credenciales en `.env`. En phpMyAdmin, importa `database/cpanel-auth-schema.sql`.
4. Si cPanel ofrece Terminal y Composer, ejecuta desde la carpeta del proyecto:

   ```sh
   composer install --no-dev --optimize-autoloader
   ```

   Si el hosting no ofrece Composer, prepara `vendor/` en un entorno compatible y súbelo junto con el proyecto.
5. Copia `.env.example` como `.env` en el servidor. Configura la URL pública en `APP_URL`, los datos MySQL en `DB_*`, mantén `APP_ENV=production` y `APP_DEBUG=false`, y genera una clave única con:

   ```sh
   php artisan key:generate --force
   ```

6. Asegúrate de que `storage/` y `bootstrap/cache/` tengan permisos de escritura para PHP.
7. Prepara las cachés de producción:

   ```sh
   php artisan optimize:clear
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

No subas `.env`, `.env.local` ni `.git/` al repositorio público. No copies el proyecto completo dentro de `public_html`; solo la carpeta `public/` debe ser accesible desde la web. Conserva una copia segura de las credenciales de administrador y no reutilices contraseñas expuestas en chats.

## Validación

```sh
php artisan test
vendor/bin/pint --test
```
