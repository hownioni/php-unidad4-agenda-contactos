<?php
/*
 * guardar.php — CREATE (lógica)
 * Recibe el formulario de crear.php por POST, lo valida en el servidor
 * e inserta el contacto con una sentencia preparada.
 */
require_once 'includes/funciones.php';
soloPost();
verificarCsrf();
require_once 'config/db.php';

$datos = leerFormulario();
$errores = validarContacto($datos);

$errorFoto = validarFoto(true);
if ($errorFoto !== null) {
    $errores['foto'] = $errorFoto;
}

if ($errores) {
    guardarEstadoFormulario('crear', $datos, $errores);
    redirigir('crear.php');
}

$foto = guardarFoto();

try {
    $stmt = $pdo->prepare(
        'INSERT INTO contactos (nombre, apellido, telefono, foto, email, direccion, notas)
         VALUES (:nombre, :apellido, :telefono, :foto, :email, :direccion, :notas)'
    );
    $stmt->execute([
        ':nombre'    => $datos['nombre'],
        ':apellido'  => $datos['apellido'],
        ':telefono'  => $datos['telefono'],
        ':foto'      => $foto,
        ':email'     => nuloSiVacio($datos['email']),
        ':direccion' => nuloSiVacio($datos['direccion']),
        ':notas'     => nuloSiVacio($datos['notas']),
    ]);
    $id = (int) $pdo->lastInsertId();
} catch (PDOException $ex) {
    borrarFoto($foto); // si falla el INSERT, no se deja la foto huérfana
    error_log('[agenda] Error al insertar: ' . $ex->getMessage());
    guardarEstadoFormulario('crear', $datos, ['foto' => 'Vuelve a seleccionar la foto.']);
    flash('error', 'No se pudo guardar el contacto. Intenta de nuevo.');
    redirigir('crear.php');
}

flash('exito', 'Contacto «' . $datos['nombre'] . ' ' . $datos['apellido'] . '» guardado correctamente.');
redirigir('ver.php?id=' . $id);
