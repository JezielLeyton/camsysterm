<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">

    <h1>✏️ Editar Categoría de Gastos</h1>

    <form method="POST" action="categorias_gastos.php">

        <input type="hidden" name="actualizar" value="1">
        <input type="hidden" name="id" value="<?= (int) $categoria['id'] ?>">

        <label>Nombre</label><br>
        <input
            type="text"
            name="nombre"
            value="<?= e($categoria['nombre']) ?>"
            maxlength="60"
            required>

        <br><br>

        <label>Color</label><br>
        <input
            type="color"
            name="color"
            value="<?= e($categoria['color']) ?>">

        <br><br>

        <label>Ícono</label><br>
        <input
            type="text"
            name="icono"
            value="<?= e($categoria['icono']) ?>"
            maxlength="50">

        <small>
            Puedes usar un emoji por ahora.
        </small>

        <br><br>

        <button class="btn" type="submit">
            Actualizar
        </button>

        <a class="btn-secondary" href="categorias_gastos.php">
            Cancelar
        </a>

    </form>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>