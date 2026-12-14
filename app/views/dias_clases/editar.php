<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">

    <h1>✏️ Editar día</h1>

    <form method="POST" action="dias_clases.php">

        <input type="hidden" name="actualizar" value="1">
        <input type="hidden" name="id" value="<?= (int)$dia['id'] ?>">

        <label>Nombre</label>

        <input
            type="text"
            name="nombre"
            value="<?= e($dia['nombre']) ?>"
            required>

        <label>Orden</label>

        <input
            type="number"
            name="orden"
            value="<?= (int)$dia['orden'] ?>"
            min="1"
            required>

        <label>Estado</label>

        <select name="activo">

            <option value="1"
                <?= (int)$dia['activo'] === 1 ? 'selected' : '' ?>>
                Activo
            </option>

            <option value="0"
                <?= (int)$dia['activo'] === 0 ? 'selected' : '' ?>>
                Inactivo
            </option>

        </select>

        <br><br>

        <button class="btn" type="submit">
            Guardar cambios
        </button>

        <a class="btn-secondary"
            href="dias_clases.php">
            Cancelar
        </a>

    </form>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>