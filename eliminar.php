<?php
/*
 * eliminar.php — DELETE
 * GET:  muestra una página de confirmación con los datos del contacto.
 * POST: elimina el contacto (con token CSRF) usando una sentencia preparada.
 */
require_once 'includes/funciones.php';
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificarCsrf();

    $id = idValido(isset($_POST['id']) ? $_POST['id'] : null);
    $contacto = $id ? buscarContacto($pdo, $id) : null;

    if (!$contacto) {
        flash('error', 'El contacto que intentas eliminar no existe.');
        redirigir('index.php');
    }

    try {
        $stmt = $pdo->prepare('DELETE FROM contactos WHERE id = :id');
        $stmt->execute([':id' => $id]);
    } catch (PDOException $ex) {
        error_log('[agenda] Error al eliminar: ' . $ex->getMessage());
        flash('error', 'No se pudo eliminar el contacto. Intenta de nuevo.');
        redirigir('ver.php?id=' . $id);
    }

    borrarFoto($contacto['foto']);
    flash('exito', 'Contacto «' . $contacto['nombre'] . ' ' . $contacto['apellido'] . '» eliminado.');
    redirigir('index.php');
}

// Petición GET: confirmación previa.
$id = idValido(isset($_GET['id']) ? $_GET['id'] : null);
$contacto = $id ? buscarContacto($pdo, $id) : null;

if (!$contacto) {
    flash('error', 'El contacto que intentas eliminar no existe.');
    redirigir('index.php');
}

$titulo = 'Eliminar contacto';
require 'includes/header.php';
?>

<div class="tarjeta confirmacion">
    <img class="avatar avatar--grande" src="<?php echo e(urlFoto($contacto['foto'])); ?>"
         alt="Foto de <?php echo e($contacto['nombre']); ?>">
    <div>
        <h1>¿Eliminar este contacto?</h1>
        <p>
            Vas a eliminar a <strong><?php echo e($contacto['nombre'] . ' ' . $contacto['apellido']); ?></strong>
            (<?php echo e($contacto['telefono']); ?>) junto con su foto. Esta acción no se puede deshacer.
        </p>
        <form action="eliminar.php" method="post" class="acciones">
            <?php echo campoCsrf(); ?>
            <input type="hidden" name="id" value="<?php echo (int) $contacto['id']; ?>">
            <button type="submit" class="boton boton--peligro">Sí, eliminar</button>
            <a class="boton boton--secundario" href="ver.php?id=<?php echo (int) $contacto['id']; ?>">Cancelar</a>
        </form>
    </div>
</div>

<?php require 'includes/footer.php'; ?>
