<?php
/*
 * crear.php — CREATE (vista)
 * Formulario para registrar un contacto. Los datos se envían por POST a guardar.php.
 */
require_once 'includes/funciones.php';

// Si guardar.php encontró errores, regresa aquí con los datos capturados y los mensajes.
$estado = recuperarEstadoFormulario('crear');
$datos = $estado ? $estado['datos'] : [
    'nombre' => '', 'apellido' => '', 'telefono' => '', 'email' => '', 'direccion' => '', 'notas' => '',
];
$errores = $estado ? $estado['errores'] : [];

$accion = 'guardar.php';
$contacto = null;

$titulo = 'Nuevo contacto';
require 'includes/header.php';
?>

<div class="titulo-pagina">
    <div>
        <h1>Nuevo contacto</h1>
        <p class="texto-suave">Captura los datos del contacto y su foto.</p>
    </div>
</div>

<?php require 'includes/formulario.php'; ?>

<?php require 'includes/footer.php'; ?>
