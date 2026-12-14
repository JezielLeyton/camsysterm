<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">

    <h1>🎼 Especialidades</h1>

    <a class="btn" href="especialidades.php?crear=1">
        ➕ Nueva Especialidad
    </a>

    <br><br>

    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Acciones</th>
        </tr>

        <?php while ($e = $especialidades->fetch(PDO::FETCH_ASSOC)) : ?>

            <tr>

                <td><?= (int) $e['id'] ?></td>

                <td><?= e($e['nombre']) ?></td>

                <td>
                    <a class="btn-secondary"
                        href="especialidades.php?editar=<?= (int) $e['id'] ?>">
                        Editar
                    </a>
                    |
                    <a class="btn-danger"
                        href="especialidades.php?eliminar=<?= (int) $e['id'] ?>"
                        onclick="return confirm('¿Eliminar esta especialidad?')">
                        Eliminar
                    </a>
                </td>

            </tr>

        <?php endwhile; ?>

    </table>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>