<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">
    <h1>Editar Apoderado</h1>

    <form method="POST" action="/apoderados.php">

        <input type="hidden" name="actualizar" value="1">
        <input type="hidden" name="id" value="<?= (int) $apoderado['id'] ?>">

        RUT:
        <input type="text" name="rut" value="<?= e($apoderado['rut']) ?>"><br>

        Nombre:
        <input type="text" name="nombre" value="<?= e($apoderado['nombre']) ?>"><br>

        Teléfono:
        <input type="text" name="telefono" value="<?= e($apoderado['telefono']) ?>"><br>

        Email:
        <input type="email" name="email" value="<?= e($apoderado['email']) ?>"><br>

        Dirección:
        <input type="text" name="direccion" value="<?= e($apoderado['direccion']) ?>"><br>

        <button class="btn" type="submit">Actualizar</button>
    </form>
</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>