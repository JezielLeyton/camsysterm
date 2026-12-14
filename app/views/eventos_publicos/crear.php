<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">

    <h1>➕ Nuevo evento</h1>

    <form method="POST" action="eventos_publicos_admin.php">

        <input type="hidden" name="crear" value="1">

        <label>Código</label>
        <input type="text" name="codigo" placeholder="gala2026" required>

        <label>Título</label>
        <input type="text" name="titulo" required>

        <label>Subtítulo</label>
        <input type="text" name="subtitulo">

        <label>Descripción</label>
        <textarea name="descripcion" rows="6"></textarea>

        <label>Carpeta de imágenes</label>
        <input type="text" name="carpeta_imagenes" placeholder="gala2026" required>

        <label>Portada</label>
        <input type="text" name="portada" placeholder="img/gala2026/thumb/1.jpg">

        <label>Mostrar en inicio</label>
        <select name="mostrar_inicio">
            <option value="1">Sí</option>
            <option value="0">No</option>
        </select>

        <label>Estado</label>
        <select name="activo">
            <option value="1">Activo</option>
            <option value="0">Inactivo</option>
        </select>

        <label>Orden</label>
        <input type="number" name="orden" value="0">

        <br><br>

        <button class="btn" type="submit">Guardar</button>
        <a class="btn-secondary" href="eventos_publicos_admin.php">Cancelar</a>

    </form>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>