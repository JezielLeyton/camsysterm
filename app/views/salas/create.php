<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>
<div class="panel">

    <h1>➕ Nueva Sala</h1>

    <form method="POST" action="salas.php">

        <input type="hidden" name="crear" value="1">

        <label>Nombre</label><br>
        <input type="text" name="nombre" required><br><br>

        <label>Permite clases grupales</label><br>
        <input type="checkbox" name="permite_grupal" value="1"><br><br>

        <button class="btn" type="submit">Guardar</button>

    </form>
</div>
<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>