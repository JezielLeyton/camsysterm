<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">

    <h1>✏️ Editar AFP</h1>

    <form method="POST" action="afp.php">

        <input type="hidden" name="actualizar" value="1">
        <input type="hidden" name="id" value="<?= (int)$afp['id'] ?>">

        <label>Nombre</label>
        <input
            type="text"
            name="nombre"
            value="<?= e($afp['nombre']) ?>"
            required>

        <label>Porcentaje</label>
        <input
            type="number"
            name="porcentaje"
            step="0.01"
            min="0"
            value="<?= e($afp['porcentaje']) ?>"
            required>

        <label>Estado</label>

        <select name="activa">

            <option value="1"
                <?= (int)$afp['activa'] === 1 ? 'selected' : '' ?>>
                Activa
            </option>

            <option value="0"
                <?= (int)$afp['activa'] === 0 ? 'selected' : '' ?>>
                Inactiva
            </option>

        </select>

        <br><br>

        <button class="btn" type="submit">
            Guardar cambios
        </button>

        <a class="btn-secondary"
            href="afp.php">
            Cancelar
        </a>

    </form>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>