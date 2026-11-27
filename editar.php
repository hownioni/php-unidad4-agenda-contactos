<?php
/*
 * editar.php — UPDATE (vista)
 * Formulario precargado con los datos del contacto. Se envía por POST a actualizar.php.
 */
require_once 'includes/funciones.php';
require_once 'config/db.php';

$id = idValido(isset($_GET['id']) ? $_GET['id'] : null);
$contacto = $id ? buscarContacto($pdo, $id) : null;

if (!$contacto) {
    flash('error', 'El contacto que intentas editar no existe.');
    redirigir('index.php');
}

// Si actualizar.php encontró errores, se muestran los datos que el usuario había escrito.
$estado = recuperarEstadoFormulario('editar-' . $id);
$datos = $estado ? $estado['datos'] : [
    'nombre'    => $contacto['nombre'],
    'apellido'  => $contacto['apellido'],
    'telefono'  => $contacto['telefono'],
    'email'     => (string) $contacto['email'],
    'direccion' => (string) $contacto['direccion'],
    'notas'     => (string) $contacto['notas'],
];
$errores = $estado ? $estado['errores'] : [];

$accion = 'actualizar.php';

$titulo = 'Editar contacto';
require 'includes/header.php';
?>

<p class="migas">
    <a href="index.php">Contactos</a> /
    <a href="ver.php?id=<?php echo (int) $contacto['id']; ?>"><?php echo e($contacto['nombre'] . ' ' . $contacto['apellido']); ?></a> /
    Editar
</p>

<div class="titulo-pagina">
    <div>
        <h1>Editar contacto</h1>
        <p class="texto-suave">Modifica los datos y guarda los cambios.</p>
    </div>
</div>

<?php require 'includes/formulario.php'; ?>

<?php require 'includes/footer.php'; ?>
