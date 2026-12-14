<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">
    <h1>✏️ Editar Sala</h1>

    <form method="POST" action="salas.php">

        <input type="hidden" name="actualizar" value="1">
        <input type="hidden" name="id" value="<?= (int) $sala['id'] ?>">

        <label>Nombre</label><br>
        <input type="text" name="nombre" value="<?= e($sala['nombre']) ?>" required><br><br>

        <label>Permite clases grupales</label><br>
        <input type="checkbox" name="permite_grupal" value="1"
            <?= (int) $sala['permite_grupal'] ? 'checked' : '' ?>><br><br>

        <button class="btn" type="submit">Actualizar</button>

    </form>
</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>