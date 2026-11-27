<?php
/*
 * menu.php
 * Menú común a todas las páginas, con un buscador que envía la consulta a index.php.
 */
$paginasMenu = [
    'index.php' => 'Contactos',
    'crear.php' => 'Nuevo contacto',
];
$busquedaMenu = isset($_GET['q']) && is_string($_GET['q']) ? $_GET['q'] : '';
?>
<nav class="menu">
    <div class="contenedor menu__contenido">
        <ul class="menu__lista">
            <?php foreach ($paginasMenu as $archivo => $texto): ?>
                <li>
                    <a class="menu__enlace<?php echo $archivo === $paginaActual ? ' activo' : ''; ?>"
                       href="<?php echo e($archivo); ?>"><?php echo e($texto); ?></a>
                </li>
            <?php endforeach; ?>
        </ul>
        <form class="menu__busqueda" action="index.php" method="get" role="search">
            <input type="search" name="q" maxlength="100" placeholder="Buscar contacto…"
                   aria-label="Buscar contacto" value="<?php echo e($busquedaMenu); ?>">
            <button type="submit" class="boton boton--chico">Buscar</button>
        </form>
    </div>
</nav>
