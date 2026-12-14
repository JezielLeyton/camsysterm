<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>
<div class="panel">
    <h1>➕ Nueva Especialidad</h1>

    <form method="POST" action="especialidades.php">

        <input type="hidden" name="crear" value="1">

        <label>Nombre</label><br>
        <input type="text" name="nombre" required><br><br>

        <button class="btn" type="submit">Guardar</button>

    </form>
</div>
<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>