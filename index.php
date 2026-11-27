<?php
/*
 * index.php — READ
 * Listado de contactos y búsqueda por nombre, apellido, teléfono o correo.
 */
require_once 'includes/funciones.php';
require_once 'config/db.php';

$busqueda = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
if (function_exists('mb_substr')) {
    $busqueda = mb_substr($busqueda, 0, 100, 'UTF-8');
}

$sql = 'SELECT id, nombre, apellido, telefono, email, foto FROM contactos';
$parametros = [];

if ($busqueda !== '') {
    // Se escapan los comodines de LIKE para que % y _ se busquen como texto literal.
    $patron = '%' . addcslashes($busqueda, '\\%_') . '%';
    $sql .= ' WHERE nombre LIKE :q1
                 OR apellido LIKE :q2
                 OR CONCAT(nombre, \' \', apellido) LIKE :q3
                 OR telefono LIKE :q4
                 OR email LIKE :q5';
    $parametros = [':q1' => $patron, ':q2' => $patron, ':q3' => $patron, ':q4' => $patron, ':q5' => $patron];
}
$sql .= ' ORDER BY nombre, apellido';

$stmt = $pdo->prepare($sql);
$stmt->execute($parametros);
$contactos = $stmt->fetchAll();

$total = (int) $pdo->query('SELECT COUNT(*) FROM contactos')->fetchColumn();

$titulo = $busqueda !== '' ? 'Búsqueda' : 'Contactos';
require 'includes/header.php';
?>

<div class="titulo-pagina">
    <div>
        <h1>Contactos</h1>
        <p class="texto-suave">
            <?php if ($busqueda !== ''): ?>
                <?php echo count($contactos); ?> resultado<?php echo count($contactos) === 1 ? '' : 's'; ?>
                para «<strong><?php echo e($busqueda); ?></strong>» de <?php echo $total; ?> contactos.
                <a href="index.php">Ver todos</a>
            <?php else: ?>
                <?php echo $total; ?> contacto<?php echo $total === 1 ? '' : 's'; ?> registrado<?php echo $total === 1 ? '' : 's'; ?>.
            <?php endif; ?>
        </p>
    </div>
    <a class="boton" href="crear.php">+ Nuevo contacto</a>
</div>

<form class="busqueda tarjeta" action="index.php" method="get" role="search">
    <label for="q">Buscar por nombre, apellido, teléfono o correo</label>
    <div class="busqueda__fila">
        <input type="search" id="q" name="q" maxlength="100" placeholder="Ej. Ana, 961, @gmail.com"
               value="<?php echo e($busqueda); ?>">
        <button type="submit" class="boton">Buscar</button>
        <?php if ($busqueda !== ''): ?>
            <a class="boton boton--secundario" href="index.php">Limpiar</a>
        <?php endif; ?>
    </div>
</form>

<?php if (!$contactos): ?>
    <div class="tarjeta vacio">
        <?php if ($busqueda !== ''): ?>
            <p>No se encontraron contactos que coincidan con «<?php echo e($busqueda); ?>».</p>
        <?php else: ?>
            <p>Todavía no hay contactos en la agenda.</p>
            <a class="boton" href="crear.php">Agregar el primero</a>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="tabla-envoltura tarjeta">
        <table class="tabla">
            <thead>
                <tr>
                    <th scope="col">Foto</th>
                    <th scope="col">Nombre</th>
                    <th scope="col">Teléfono</th>
                    <th scope="col">Correo</th>
                    <th scope="col" class="tabla__acciones">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($contactos as $c): ?>
                    <tr>
                        <td>
                            <img class="avatar" src="<?php echo e(urlFoto($c['foto'])); ?>"
                                 alt="Foto de <?php echo e($c['nombre']); ?>" width="48" height="48" loading="lazy">
                        </td>
                        <td>
                            <a class="tabla__nombre" href="ver.php?id=<?php echo (int) $c['id']; ?>">
                                <?php echo e($c['nombre'] . ' ' . $c['apellido']); ?>
                            </a>
                        </td>
                        <td><a href="tel:<?php echo e(preg_replace('/[^0-9+]/', '', $c['telefono'])); ?>"><?php echo e($c['telefono']); ?></a></td>
                        <td>
                            <?php if ($c['email'] !== null && $c['email'] !== ''): ?>
                                <a href="mailto:<?php echo e($c['email']); ?>"><?php echo e($c['email']); ?></a>
                            <?php else: ?>
                                <span class="texto-suave">—</span>
                            <?php endif; ?>
                        </td>
                        <td class="tabla__acciones">
                            <a class="boton boton--chico boton--secundario" href="ver.php?id=<?php echo (int) $c['id']; ?>">Ver</a>
                            <a class="boton boton--chico" href="editar.php?id=<?php echo (int) $c['id']; ?>">Editar</a>
                            <a class="boton boton--chico boton--peligro" href="eliminar.php?id=<?php echo (int) $c['id']; ?>">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require 'includes/footer.php'; ?>
