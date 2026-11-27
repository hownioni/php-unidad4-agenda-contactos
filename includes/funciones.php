<?php
/*
 * funciones.php
 * Funciones compartidas por todas las páginas: sesión, escape de salida,
 * token CSRF, mensajes flash, validación de formularios y manejo de fotos.
 * Se carga con require_once al inicio de cada página.
 */

// Nunca mostrar errores de PHP ni de SQL al usuario; se registran en el log del servidor.
ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);
date_default_timezone_set('America/Mexico_City');

session_start();

// La salida se acumula en un búfer para poder reemplazarla por una página de error si algo falla.
ob_start();

define('DIR_FOTOS', dirname(__DIR__) . '/archivos/');
define('URL_FOTOS', 'archivos/');
define('FOTO_MAX_BYTES', 2 * 1024 * 1024); // 2 MB

// Tipos de imagen permitidos para la foto: tipo detectado => extensión del archivo.
$GLOBALS['TIPOS_FOTO'] = [
    IMAGETYPE_JPEG => 'jpg',
    IMAGETYPE_PNG  => 'png',
    IMAGETYPE_GIF  => 'gif',
    IMAGETYPE_WEBP => 'webp',
];

/** Escapa un valor para imprimirlo de forma segura en HTML (previene XSS). */
function e($valor)
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

/** Muestra una página de error genérica y termina la ejecución. */
function errorFatal($mensaje)
{
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    http_response_code(500);
    $titulo = 'Error';
    $paginaActual = '';
    require __DIR__ . '/header.php';
    echo '<div class="tarjeta"><h1>Ocurrió un problema</h1><p>' . e($mensaje) . '</p>'
        . '<a class="boton" href="index.php">Volver al inicio</a></div>';
    require __DIR__ . '/footer.php';
    exit;
}

// Cualquier excepción no capturada (por ejemplo, un error de SQL) se registra en el log
// y el usuario solo ve un mensaje genérico, sin detalles técnicos.
set_exception_handler(function ($ex) {
    error_log('[agenda] ' . get_class($ex) . ': ' . $ex->getMessage());
    errorFatal('No fue posible completar la operación. Intenta de nuevo más tarde.');
});

function redirigir($url)
{
    header('Location: ' . $url);
    exit;
}

/** Permite solo peticiones POST en los scripts que modifican datos. */
function soloPost()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirigir('index.php');
    }
}

/* ---------- Mensajes flash (se muestran una sola vez tras redirigir) ---------- */

function flash($tipo, $mensaje)
{
    $_SESSION['flash'] = ['tipo' => $tipo, 'mensaje' => $mensaje];
}

function obtenerFlash()
{
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

/* ---------- Token CSRF ---------- */

function tokenCsrf()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function campoCsrf()
{
    return '<input type="hidden" name="csrf" value="' . e(tokenCsrf()) . '">';
}

function verificarCsrf()
{
    $token = isset($_POST['csrf']) ? $_POST['csrf'] : '';
    if (!is_string($token) || !hash_equals(tokenCsrf(), $token)) {
        flash('error', 'La solicitud no es válida o expiró. Intenta de nuevo.');
        redirigir('index.php');
    }
}

/* ---------- Datos del contacto ---------- */

/** Convierte un parámetro en un id entero positivo, o null si no es válido. */
function idValido($valor)
{
    $id = filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? null : $id;
}

/** Obtiene un contacto por id con una sentencia preparada. */
function buscarContacto(PDO $pdo, $id)
{
    $stmt = $pdo->prepare('SELECT * FROM contactos WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $contacto = $stmt->fetch();
    return $contacto ?: null;
}

/** Lee y limpia (trim) los campos de texto del formulario enviado por POST. */
function leerFormulario()
{
    $campos = ['nombre', 'apellido', 'telefono', 'email', 'direccion', 'notas'];
    $datos = [];
    foreach ($campos as $campo) {
        $valor = isset($_POST[$campo]) && is_string($_POST[$campo]) ? $_POST[$campo] : '';
        $datos[$campo] = trim($valor);
    }
    return $datos;
}

function longitud($texto)
{
    return function_exists('mb_strlen') ? mb_strlen($texto, 'UTF-8') : preg_match_all('/./us', $texto);
}

/** Validación en servidor. Devuelve un arreglo campo => mensaje de error. */
function validarContacto(array $d)
{
    $errores = [];
    $soloLetras = '/^[\p{L}][\p{L}\s\'.-]*$/u';

    if ($d['nombre'] === '') {
        $errores['nombre'] = 'El nombre es obligatorio.';
    } elseif (longitud($d['nombre']) > 60 || !preg_match($soloLetras, $d['nombre'])) {
        $errores['nombre'] = 'El nombre solo admite letras (máximo 60 caracteres).';
    }

    if ($d['apellido'] === '') {
        $errores['apellido'] = 'El apellido es obligatorio.';
    } elseif (longitud($d['apellido']) > 60 || !preg_match($soloLetras, $d['apellido'])) {
        $errores['apellido'] = 'El apellido solo admite letras (máximo 60 caracteres).';
    }

    $digitos = preg_replace('/\D/', '', $d['telefono']);
    if ($d['telefono'] === '') {
        $errores['telefono'] = 'El teléfono es obligatorio.';
    } elseif (!preg_match('/^\+?[0-9\s()-]{7,20}$/', $d['telefono']) || strlen($digitos) < 7 || strlen($digitos) > 15) {
        $errores['telefono'] = 'Escribe un teléfono válido (7 a 15 dígitos; se permiten espacios, guiones, paréntesis y +).';
    }

    if ($d['email'] !== '') {
        if (longitud($d['email']) > 120 || filter_var($d['email'], FILTER_VALIDATE_EMAIL) === false) {
            $errores['email'] = 'El correo electrónico no tiene un formato válido.';
        }
    }

    if (longitud($d['direccion']) > 255) {
        $errores['direccion'] = 'La dirección admite máximo 255 caracteres.';
    }

    if (longitud($d['notas']) > 1000) {
        $errores['notas'] = 'Las notas admiten máximo 1000 caracteres.';
    }

    return $errores;
}

/** Convierte los campos opcionales vacíos en NULL antes de guardarlos. */
function nuloSiVacio($valor)
{
    return $valor === '' ? null : $valor;
}

/* ---------- Foto del contacto ---------- */

/** Indica si en la petición viene un archivo en el campo "foto". */
function hayFoto()
{
    return isset($_FILES['foto']) && is_array($_FILES['foto'])
        && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE;
}

/** Valida la foto subida. Devuelve un mensaje de error o null si es válida. */
function validarFoto($obligatoria)
{
    if (!hayFoto()) {
        return $obligatoria ? 'La foto es obligatoria.' : null;
    }
    $archivo = $_FILES['foto'];
    if ($archivo['error'] === UPLOAD_ERR_INI_SIZE || $archivo['error'] === UPLOAD_ERR_FORM_SIZE) {
        return 'La foto supera el tamaño máximo de 2 MB.';
    }
    if ($archivo['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($archivo['tmp_name'])) {
        return 'No se pudo recibir la foto. Intenta de nuevo.';
    }
    if ($archivo['size'] > FOTO_MAX_BYTES) {
        return 'La foto supera el tamaño máximo de 2 MB.';
    }
    // Se revisa el contenido real del archivo, no la extensión que envía el navegador.
    $info = @getimagesize($archivo['tmp_name']);
    if ($info === false || !isset($GLOBALS['TIPOS_FOTO'][$info[2]])) {
        return 'La foto debe ser una imagen JPG, PNG, GIF o WEBP.';
    }
    return null;
}

/** Mueve la foto ya validada a archivos/ con un nombre aleatorio y devuelve ese nombre. */
function guardarFoto()
{
    $info = getimagesize($_FILES['foto']['tmp_name']);
    $nombre = bin2hex(random_bytes(16)) . '.' . $GLOBALS['TIPOS_FOTO'][$info[2]];
    if (!move_uploaded_file($_FILES['foto']['tmp_name'], DIR_FOTOS . $nombre)) {
        throw new RuntimeException('No se pudo mover la foto subida a ' . DIR_FOTOS);
    }
    return $nombre;
}

function borrarFoto($nombre)
{
    $ruta = DIR_FOTOS . basename((string) $nombre);
    if ($nombre !== '' && is_file($ruta)) {
        @unlink($ruta);
    }
}

function urlFoto($nombre)
{
    return URL_FOTOS . rawurlencode(basename((string) $nombre));
}

/* ---------- Formulario: conservar datos y errores entre redirecciones ---------- */

function guardarEstadoFormulario($clave, array $datos, array $errores)
{
    $_SESSION['formulario'][$clave] = ['datos' => $datos, 'errores' => $errores];
}

function recuperarEstadoFormulario($clave)
{
    if (empty($_SESSION['formulario'][$clave])) {
        return null;
    }
    $estado = $_SESSION['formulario'][$clave];
    unset($_SESSION['formulario'][$clave]);
    return $estado;
}
