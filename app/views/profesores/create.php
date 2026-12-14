<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>
<div class="panel">

    <body>

        <h1>➕ Nuevo Profesor</h1>

        <form method="POST" action="/profesores.php">

            <input type="hidden" name="crear" value="1">

            <label>RUT</label><br>
            <input type="text" name="rut" required><br><br>

            <label>Nombre</label><br>
            <input type="text" name="nombre" required><br><br>

            <label>Dirección</label><br>
            <input type="text" name="direccion"><br><br>

            <label>Teléfono</label><br>
            <input type="text" name="telefono"><br><br>

            <label>Email</label><br>
            <input type="email" name="email"><br><br>

            <button class="btn" type="submit">Guardar</button>

        </form>
</div>
<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>