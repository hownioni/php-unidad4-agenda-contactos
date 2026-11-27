# Mini Proyecto 2 · Unidad 4: Agenda de Contactos con PHP y MySQL

Aplicación web dinámica para gestionar una agenda de contactos con operaciones CRUD completas (crear, listar, ver, editar y eliminar), búsqueda y fotos, desarrollada con PHP, MySQL y PDO.

## Equipo

- Enrique Alejandro Alvares Escobar
- José Luis Gómez Gutiérrez
- Sergio Luna Antón

## Materia

**Programación Web**, Unidad 4: Programación del lado del servidor con PHP.

## Descripción

Cada contacto guarda nombre, apellido, teléfono y foto (obligatorios), además de correo, dirección y notas (opcionales). Todas las operaciones se ejecutan en el servidor con PHP sobre una base de datos MySQL/MariaDB: el navegador solo envía formularios y muestra el HTML que genera PHP.

Las páginas comparten encabezado, menú (con buscador) y pie de página, que se incluyen con `require`. Los formularios que modifican datos usan POST y, después de procesarse, redirigen a otra página (patrón PRG) mostrando un mensaje de éxito o error.

## Tecnologías utilizadas

- **PHP** (compatible con 7.4 y 8.x)
- **MySQL / MariaDB**
- **PDO** con sentencias preparadas (`prepare()` y `execute()`)
- HTML5 y CSS externo (sin frameworks)

## Funcionalidades implementadas

| Página | Operación | Descripción |
| --- | --- | --- |
| `index.php` | READ | Listado de contactos ordenado por nombre y búsqueda por nombre, apellido, nombre completo, teléfono o correo (`LIKE` con parámetros) |
| `crear.php` | CREATE (vista) | Formulario HTML5 con validación en el cliente (`required`, `type="email"`, `type="tel"`, `pattern`, `maxlength`, `accept`) |
| `guardar.php` | CREATE (lógica) | Valida en el servidor, guarda la foto en `archivos/` e inserta con `INSERT` preparado |
| `ver.php` | READ individual | Detalle del contacto con `SELECT ... WHERE id = :id` |
| `editar.php` | UPDATE (vista) | Formulario precargado con los datos actuales y la foto |
| `actualizar.php` | UPDATE (lógica) | Valida en el servidor y ejecuta `UPDATE` preparado; si se sube una foto nueva, reemplaza la anterior |
| `eliminar.php` | DELETE | Página de confirmación previa (GET) y eliminación por POST con `DELETE` preparado; también borra la foto |

### Seguridad

- **Sentencias preparadas** en todas las consultas con datos del usuario (prevención de inyección SQL), con `PDO::ATTR_EMULATE_PREPARES` desactivado.
- **`htmlspecialchars()`** (función `e()`) en toda la salida de datos (prevención de XSS).
- **Validación en el servidor** de cada campo: obligatorios, longitud, solo letras en nombre y apellido, formato de teléfono y `filter_var(..., FILTER_VALIDATE_EMAIL)` para el correo.
- **Fotos:** se valida el contenido real con `getimagesize()` (JPG, PNG, GIF o WEBP, máximo 2 MB), se guardan con un nombre aleatorio y `archivos/.htaccess` impide ejecutar scripts en esa carpeta.
- **Token CSRF** en todos los formularios que modifican datos; crear, actualizar y eliminar solo aceptan POST.
- **Errores ocultos al usuario:** los errores de PDO/SQL se registran con `error_log()` y el usuario solo ve un mensaje genérico.
- Las credenciales de la base de datos están en `config/credenciales.php`, que no se sube al repositorio.

## Estructura

```
/
├── index.php            # listado y búsqueda (READ)
├── crear.php            # formulario de creación
├── guardar.php          # procesa el INSERT
├── editar.php           # formulario de edición
├── actualizar.php       # procesa el UPDATE
├── ver.php              # detalle de un contacto
├── eliminar.php         # confirmación y DELETE
├── database.sql         # estructura de la tabla contactos
├── config/
│   ├── db.php                   # conexión PDO
│   └── credenciales.ejemplo.php # plantilla de credenciales
├── includes/
│   ├── funciones.php    # escape, CSRF, validación, fotos, mensajes
│   ├── header.php
│   ├── menu.php
│   ├── formulario.php   # formulario compartido por crear y editar
│   └── footer.php
├── css/
│   └── styles.css
├── img/                 # logo y favicon
└── archivos/            # fotos de los contactos
```

## Instalación

1. Crear una base de datos MySQL/MariaDB.
2. Copiar `config/credenciales.ejemplo.php` como `config/credenciales.php` y escribir los datos de conexión.
3. Subir los archivos al servidor. La tabla `contactos` se crea automáticamente en la primera visita (o se puede importar `database.sql` desde phpMyAdmin).
4. Verificar que la carpeta `archivos/` tenga permisos de escritura.

Para ejecutarlo localmente:

```bash
php -S localhost:8000
```

## Enlaces

- Repositorio: <https://github.com/hownioni/php-unidad4-agenda-contactos>
- Sitio publicado: <http://minipeweb42.fast-page.org/>
