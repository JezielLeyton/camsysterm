<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">
    <h1>Profesores</h1>

    <a class="btn" href="profesores.php?crear=1">Nuevo profesor</a>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>RUT</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Acciones</th>
        </tr>

        <?php while ($row = $profesores->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <td><?= (int) $row['id'] ?></td>
                <td><?= e($row['rut']) ?></td>
                <td><?= e($row['nombre']) ?></td>
                <td><?= e($row['email']) ?></td>
                <td>
                    <a class="btn-secondary" href="profesores.php?editar=<?= (int) $row['id'] ?>">Editar</a>
                    <a class="btn-danger"
                        href="profesores.php?eliminar=<?= (int) $row['id'] ?>"
                        onclick="return confirm('¿Eliminar este profesor?')">
                        Eliminar
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>

    </table>

    <?php
    $baseUrl = 'profesores.php';
    require __DIR__ . '/../components/paginacion.php';
    ?>
</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>