<?php
/*
 * ver.php — READ individual
 * Muestra el detalle de un contacto buscado por su id.
 */
require_once 'includes/funciones.php';
require_once 'config/db.php';

$id = idValido(isset($_GET['id']) ? $_GET['id'] : null);
$contacto = $id ? buscarContacto($pdo, $id) : null;

if (!$contacto) {
    flash('error', 'El contacto solicitado no existe.');
    redirigir('index.php');
}

/** Muestra un campo opcional o un guion si está vacío. */
function valorOpcional($valor)
{
    if ($valor === null || $valor === '') {
        return '<span class="texto-suave">—</span>';
    }
    return nl2br(e($valor));
}

$titulo = $contacto['nombre'] . ' ' . $contacto['apellido'];
require 'includes/header.php';
?>

<p class="migas"><a href="index.php">Contactos</a> / <?php echo e($titulo); ?></p>

<article class="tarjeta detalle">
    <img class="detalle__foto" src="<?php echo e(urlFoto($contacto['foto'])); ?>"
         alt="Foto de <?php echo e($titulo); ?>" width="200" height="200">

    <div class="detalle__datos">
        <h1><?php echo e($titulo); ?></h1>

        <dl class="lista-datos">
            <dt>Teléfono</dt>
            <dd>
                <a href="tel:<?php echo e(preg_replace('/[^0-9+]/', '', $contacto['telefono'])); ?>">
                    <?php echo e($contacto['telefono']); ?>
                </a>
            </dd>

            <dt>Correo electrónico</dt>
            <dd>
                <?php if ($contacto['email'] !== null && $contacto['email'] !== ''): ?>
                    <a href="mailto:<?php echo e($contacto['email']); ?>"><?php echo e($contacto['email']); ?></a>
                <?php else: ?>
                    <?php echo valorOpcional(null); ?>
                <?php endif; ?>
            </dd>

            <dt>Dirección</dt>
            <dd><?php echo valorOpcional($contacto['direccion']); ?></dd>

            <dt>Notas</dt>
            <dd><?php echo valorOpcional($contacto['notas']); ?></dd>

            <dt>Registrado</dt>
            <dd><?php echo e(date('d/m/Y H:i', strtotime($contacto['creado_en']))); ?></dd>

            <?php if ($contacto['actualizado_en'] !== null): ?>
                <dt>Última modificación</dt>
                <dd><?php echo e(date('d/m/Y H:i', strtotime($contacto['actualizado_en']))); ?></dd>
            <?php endif; ?>
        </dl>

        <div class="acciones">
            <a class="boton" href="editar.php?id=<?php echo (int) $contacto['id']; ?>">Editar</a>
            <a class="boton boton--peligro" href="eliminar.php?id=<?php echo (int) $contacto['id']; ?>">Eliminar</a>
            <a class="boton boton--secundario" href="index.php">Volver al listado</a>
        </div>
    </div>
</article>

<?php require 'includes/footer.php'; ?>
