<?php
/*
 * formulario.php
 * Formulario de contacto compartido por crear.php y editar.php.
 * Variables que debe definir la página que lo incluye:
 *   $accion    script que procesa el formulario (guardar.php o actualizar.php)
 *   $datos     valores de los campos
 *   $errores   errores de validación del servidor (campo => mensaje)
 *   $contacto  contacto que se edita, o null al crear
 */
$esEdicion = $contacto !== null;

/** Imprime el mensaje de error de un campo, si lo hay. */
function errorCampo(array $errores, $campo)
{
    if (isset($errores[$campo])) {
        echo '<p class="campo__error" id="error-' . e($campo) . '">' . e($errores[$campo]) . '</p>';
    }
}

function claseCampo(array $errores, $campo)
{
    return isset($errores[$campo]) ? 'campo campo--error' : 'campo';
}
?>
<?php if ($errores): ?>
    <div class="aviso aviso--error" role="alert">
        Revisa los campos marcados: el formulario tiene <?php echo count($errores); ?>
        <?php echo count($errores) === 1 ? 'error' : 'errores'; ?>.
    </div>
<?php endif; ?>

<form class="tarjeta formulario" action="<?php echo e($accion); ?>" method="post" enctype="multipart/form-data">
    <?php echo campoCsrf(); ?>
    <input type="hidden" name="MAX_FILE_SIZE" value="<?php echo FOTO_MAX_BYTES; ?>">
    <?php if ($esEdicion): ?>
        <input type="hidden" name="id" value="<?php echo (int) $contacto['id']; ?>">
    <?php endif; ?>

    <div class="formulario__rejilla">
        <div class="<?php echo claseCampo($errores, 'nombre'); ?>">
            <label for="nombre">Nombre <span class="obligatorio">*</span></label>
            <input type="text" id="nombre" name="nombre" required maxlength="60"
                   pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ][A-Za-zÁÉÍÓÚÜÑáéíóúüñ\s'.\-]*"
                   title="Solo letras" autocomplete="given-name"
                   value="<?php echo e($datos['nombre']); ?>">
            <?php errorCampo($errores, 'nombre'); ?>
        </div>

        <div class="<?php echo claseCampo($errores, 'apellido'); ?>">
            <label for="apellido">Apellido <span class="obligatorio">*</span></label>
            <input type="text" id="apellido" name="apellido" required maxlength="60"
                   pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ][A-Za-zÁÉÍÓÚÜÑáéíóúüñ\s'.\-]*"
                   title="Solo letras" autocomplete="family-name"
                   value="<?php echo e($datos['apellido']); ?>">
            <?php errorCampo($errores, 'apellido'); ?>
        </div>

        <div class="<?php echo claseCampo($errores, 'telefono'); ?>">
            <label for="telefono">Teléfono <span class="obligatorio">*</span></label>
            <input type="tel" id="telefono" name="telefono" required maxlength="20"
                   pattern="\+?[0-9\s()\-]{7,20}" title="De 7 a 15 dígitos; se permiten espacios, guiones, paréntesis y +"
                   placeholder="Ej. 961 123 4567" autocomplete="tel"
                   value="<?php echo e($datos['telefono']); ?>">
            <?php errorCampo($errores, 'telefono'); ?>
        </div>

        <div class="<?php echo claseCampo($errores, 'email'); ?>">
            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email" maxlength="120"
                   placeholder="nombre@ejemplo.com" autocomplete="email"
                   value="<?php echo e($datos['email']); ?>">
            <?php errorCampo($errores, 'email'); ?>
        </div>

        <div class="<?php echo claseCampo($errores, 'direccion'); ?> campo--ancho">
            <label for="direccion">Dirección</label>
            <input type="text" id="direccion" name="direccion" maxlength="255" autocomplete="street-address"
                   value="<?php echo e($datos['direccion']); ?>">
            <?php errorCampo($errores, 'direccion'); ?>
        </div>

        <div class="<?php echo claseCampo($errores, 'notas'); ?> campo--ancho">
            <label for="notas">Notas</label>
            <textarea id="notas" name="notas" rows="4" maxlength="1000"><?php echo e($datos['notas']); ?></textarea>
            <?php errorCampo($errores, 'notas'); ?>
        </div>

        <div class="<?php echo claseCampo($errores, 'foto'); ?> campo--ancho">
            <label for="foto">
                Foto <?php echo $esEdicion ? '(opcional: elige una para reemplazar la actual)' : '<span class="obligatorio">*</span>'; ?>
            </label>
            <div class="campo__foto">
                <?php if ($esEdicion): ?>
                    <img class="avatar avatar--mediano" src="<?php echo e(urlFoto($contacto['foto'])); ?>"
                         alt="Foto actual de <?php echo e($contacto['nombre']); ?>">
                <?php endif; ?>
                <input type="file" id="foto" name="foto"
                       accept="image/jpeg,image/png,image/gif,image/webp"
                       <?php echo $esEdicion ? '' : 'required'; ?>>
            </div>
            <p class="campo__ayuda">JPG, PNG, GIF o WEBP de máximo 2 MB.</p>
            <?php errorCampo($errores, 'foto'); ?>
        </div>
    </div>

    <p class="campo__ayuda"><span class="obligatorio">*</span> Campo obligatorio</p>

    <div class="acciones">
        <button type="submit" class="boton"><?php echo $esEdicion ? 'Guardar cambios' : 'Guardar contacto'; ?></button>
        <a class="boton boton--secundario"
           href="<?php echo $esEdicion ? 'ver.php?id=' . (int) $contacto['id'] : 'index.php'; ?>">Cancelar</a>
    </div>
</form>
