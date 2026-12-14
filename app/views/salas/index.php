<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">
    <h1>🏢 Salas</h1>

    <a class="btn" href="salas.php?crear=1">+ Nueva Sala</a>

    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Grupal</th>
            <th>Acciones</th>
        </tr>

        <?php while ($s = $salas->fetch(PDO::FETCH_ASSOC)) : ?>
            <tr>
                <td><?= (int) $s['id'] ?></td>
                <td><?= e($s['nombre']) ?></td>
                <td><?= (int) $s['permite_grupal'] ? 'Sí' : 'No' ?></td>
                <td>
                    <a class="btn-secondary" href="salas.php?editar=<?= (int) $s['id'] ?>">Editar</a> |
                    <a class="btn-danger"
                        href="salas.php?eliminar=<?= (int) $s['id'] ?>"
                        onclick="return confirm('¿Eliminar esta sala?')">
                        Eliminar
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>

    </table>
</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>