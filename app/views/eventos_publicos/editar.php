<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">

    <h1>✏️ Editar evento</h1>

    <form method="POST" action="eventos_publicos_admin.php">

        <input type="hidden" name="actualizar" value="1">
        <input type="hidden" name="id" value="<?= (int) $evento['id'] ?>">

        <label>Código</label>
        <input type="text" name="codigo" value="<?= e($evento['codigo']) ?>" required>

        <label>Título</label>
        <input type="text" name="titulo" value="<?= e($evento['titulo']) ?>" required>

        <label>Subtítulo</label>
        <input type="text" name="subtitulo" value="<?= e($evento['subtitulo']) ?>">

        <label>Descripción</label>
        <textarea name="descripcion" rows="6"><?= e($evento['descripcion']) ?></textarea>

        <label>Carpeta de imágenes</label>
        <input type="text" name="carpeta_imagenes" value="<?= e($evento['carpeta_imagenes']) ?>" required>

        <label>Portada</label>
        <input type="text" name="portada" value="<?= e($evento['portada']) ?>">

        <label>Mostrar en inicio</label>
        <select name="mostrar_inicio">
            <option value="1" <?= (int) $evento['mostrar_inicio'] === 1 ? 'selected' : '' ?>>Sí</option>
            <option value="0" <?= (int) $evento['mostrar_inicio'] === 0 ? 'selected' : '' ?>>No</option>
        </select>

        <label>Estado</label>
        <select name="activo">
            <option value="1" <?= (int) $evento['activo'] === 1 ? 'selected' : '' ?>>Activo</option>
            <option value="0" <?= (int) $evento['activo'] === 0 ? 'selected' : '' ?>>Inactivo</option>
        </select>

        <label>Orden</label>
        <input type="number" name="orden" value="<?= (int) $evento['orden'] ?>">

        <br><br>

        <button class="btn" type="submit">Guardar cambios</button>
        <a class="btn-secondary" href="eventos_publicos_admin.php">Cancelar</a>

    </form>

    <hr>

    <hr>

    <h2>📷 Galería</h2>

    <form method="POST" action="eventos_publicos_admin.php" enctype="multipart/form-data">

        <input type="hidden" name="subir_imagenes" value="1">
        <input type="hidden" name="evento_id" value="<?= (int) $evento['id'] ?>">

        <label>Subir fotografías</label>
        <input
            type="file"
            name="imagenes[]"
            multiple
            accept="image/jpeg,image/png,image/webp">

        <br><br>

        <button class="btn" type="submit">
            📷 Subir imágenes
        </button>

    </form>

    <br>

    <?php if (empty($imagenes)): ?>

        <p>No hay imágenes registradas para este evento.</p>

    <?php else: ?>

        <div class="eventos-galeria-admin">

            <?php foreach ($imagenes as $img): ?>

                <div class="evento-img-admin">

                    <img
                        class="evento-img-preview"
                        src="img/<?= e($evento['carpeta_imagenes']) ?>/thumb/<?= e($img['archivo']) ?>"
                        data-full="img/<?= e($evento['carpeta_imagenes']) ?>/grande/<?= e($img['archivo']) ?>"
                        alt="<?= e($img['archivo']) ?>">

                    <p>
                        <strong><?= e($img['archivo']) ?></strong><br>
                        Orden: <?= (int) $img['orden'] ?>
                    </p>

                    <?php if ((int) $img['portada'] === 1): ?>
                        <p>⭐ Portada</p>
                    <?php else: ?>
                        <a class="btn-secondary"
                            href="eventos_publicos_admin.php?evento_id=<?= (int) $evento['id'] ?>&portada_imagen=<?= (int) $img['id'] ?>">
                            ⭐ Usar portada
                        </a>
                    <?php endif; ?>

                    <br><br>

                    <a class="btn-danger"
                        href="eventos_publicos_admin.php?evento_id=<?= (int) $evento['id'] ?>&eliminar_imagen=<?= (int) $img['id'] ?>"
                        onclick="return confirm('¿Eliminar esta imagen del evento?')">
                        🗑 Eliminar
                    </a>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</div>
<div class="admin-lightbox" id="adminLightbox">
    <button class="admin-lightbox__cerrar" type="button" id="cerrarAdminLightbox">×</button>
    <img id="adminLightboxImg" src="" alt="Vista previa">
</div>

<script>
    document.querySelectorAll('.evento-img-preview').forEach(img => {
        img.addEventListener('click', () => {
            document.getElementById('adminLightboxImg').src = img.dataset.full;
            document.getElementById('adminLightbox').classList.add('admin-lightbox--activo');
        });
    });

    document.getElementById('cerrarAdminLightbox').addEventListener('click', () => {
        document.getElementById('adminLightbox').classList.remove('admin-lightbox--activo');
    });

    document.getElementById('adminLightbox').addEventListener('click', e => {
        if (e.target.id === 'adminLightbox') {
            e.currentTarget.classList.remove('admin-lightbox--activo');
        }
    });
</script>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>