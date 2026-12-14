<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">

    <h1>Listado de Apoderados</h1>

    <a class="btn" href="/apoderados.php?crear">+ Nuevo Apoderado</a>

    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>RUT</th>
            <th>Nombre</th>
            <th>Teléfono</th>
            <th>Email</th>
            <th>Dirección</th>
            <th>Acciones</th>
        </tr>

        <?php while ($row = $apoderados->fetch(PDO::FETCH_ASSOC)) : ?>

            <tr>

                <td><?= (int) $row['id'] ?></td>

                <td><?= e($row['rut']) ?></td>

                <td><?= e($row['nombre']) ?></td>

                <td><?= e($row['telefono']) ?></td>

                <td><?= e($row['email']) ?></td>

                <td><?= e($row['direccion']) ?></td>

                <td>
                    <a href="/apoderados.php?editar=<?= (int) $row['id'] ?>">
                        Editar
                    </a>
                    |
                    <a href="/apoderados.php?eliminar=<?= (int) $row['id'] ?>"
                        onclick="return confirm('¿Eliminar?')">
                        Eliminar
                    </a>
                </td>

            </tr>

        <?php endwhile; ?>

    </table>

    <?php
    $baseUrl = 'apoderados.php';
    require __DIR__ . '/../components/paginacion.php';
    ?>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>