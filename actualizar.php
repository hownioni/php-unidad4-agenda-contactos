<?php
/*
 * actualizar.php — UPDATE (lógica)
 * Recibe el formulario de editar.php por POST, lo valida en el servidor
 * y actualiza el contacto con una sentencia preparada.
 */
require_once 'includes/funciones.php';
soloPost();
verificarCsrf();
require_once 'config/db.php';

$id = idValido(isset($_POST['id']) ? $_POST['id'] : null);
$contacto = $id ? buscarContacto($pdo, $id) : null;

if (!$contacto) {
    flash('error', 'El contacto que intentas actualizar no existe.');
    redirigir('index.php');
}

$datos = leerFormulario();
$errores = validarContacto($datos);

// En la edición la foto es opcional: si no se elige una nueva, se conserva la actual.
$errorFoto = validarFoto(false);
if ($errorFoto !== null) {
    $errores['foto'] = $errorFoto;
}

if ($errores) {
    guardarEstadoFormulario('editar-' . $id, $datos, $errores);
    redirigir('editar.php?id=' . $id);
}

$fotoNueva = hayFoto() ? guardarFoto() : null;

try {
    $stmt = $pdo->prepare(
        'UPDATE contactos
            SET nombre = :nombre,
                apellido = :apellido,
                telefono = :telefono,
                foto = :foto,
                email = :email,
                direccion = :direccion,
                notas = :notas
          WHERE id = :id'
    );
    $stmt->execute([
        ':nombre'    => $datos['nombre'],
        ':apellido'  => $datos['apellido'],
        ':telefono'  => $datos['telefono'],
        ':foto'      => $fotoNueva !== null ? $fotoNueva : $contacto['foto'],
        ':email'     => nuloSiVacio($datos['email']),
        ':direccion' => nuloSiVacio($datos['direccion']),
        ':notas'     => nuloSiVacio($datos['notas']),
        ':id'        => $id,
    ]);
} catch (PDOException $ex) {
    if ($fotoNueva !== null) {
        borrarFoto($fotoNueva);
    }
    error_log('[agenda] Error al actualizar: ' . $ex->getMessage());
    guardarEstadoFormulario('editar-' . $id, $datos, []);
    flash('error', 'No se pudieron guardar los cambios. Intenta de nuevo.');
    redirigir('editar.php?id=' . $id);
}

// La foto anterior se borra solo después de que el UPDATE se completó.
if ($fotoNueva !== null) {
    borrarFoto($contacto['foto']);
}

flash('exito', 'Los cambios de «' . $datos['nombre'] . ' ' . $datos['apellido'] . '» se guardaron correctamente.');
redirigir('ver.php?id=' . $id);
