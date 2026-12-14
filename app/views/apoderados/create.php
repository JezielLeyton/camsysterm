<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>
<div class="panel">
    <h1>Crear Apoderado</h1>

    <form method="POST" action="/apoderados.php">

        <input type="hidden" name="crear" value="1">

        RUT: <input type="text" name="rut"><br>
        Nombre: <input type="text" name="nombre"><br>
        Teléfono: <input type="text" name="telefono"><br>
        Email: <input type="email" name="email"><br>
        Dirección: <input type="text" name="direccion"><br>

        <button class="btn" type="submit">Guardar</button>
    </form>
</div>
<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>