<?php
/*
 * header.php
 * Encabezado común. Antes de incluirlo, cada página define $titulo.
 */
if (!isset($titulo)) {
    $titulo = 'Agenda';
}
if (!isset($paginaActual)) {
    $paginaActual = basename($_SERVER['PHP_SELF']);
}
$mensajeFlash = obtenerFlash();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($titulo); ?> | Agenda de Contactos</title>
    <link rel="icon" type="image/svg+xml" href="img/favicon.svg">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
<header class="encabezado">
    <div class="contenedor encabezado__contenido">
        <a href="index.php" class="logo">
            <img class="logo__imagen" src="img/logo.svg" alt="" width="44" height="44">
            <span>
                <span class="logo__texto">Agenda de Contactos</span>
                <span class="logo__sub">PHP · MySQL · PDO</span>
            </span>
        </a>
    </div>
    <?php require __DIR__ . '/menu.php'; ?>
</header>

<main class="contenedor contenido">
<?php if ($mensajeFlash): ?>
    <div class="aviso aviso--<?php echo e($mensajeFlash['tipo']); ?>" role="status">
        <?php echo e($mensajeFlash['mensaje']); ?>
    </div>
<?php endif; ?>
