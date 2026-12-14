<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">

    <h1>✏️ Editar Especialidad</h1>

    <form method="POST" action="especialidades.php">

        <input type="hidden" name="actualizar" value="1">
        <input type="hidden" name="id" value="<?= (int) $especialidad['id'] ?>">

        <label>Nombre</label><br>
        <input
            type="text"
            name="nombre"
            value="<?= e($especialidad['nombre']) ?>"
            required>

        <br><br>

        <button class="btn" type="submit">
            Actualizar
        </button>

    </form>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>