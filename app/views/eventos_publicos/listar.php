<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">

    <h1>🎭 Eventos</h1>

    <a class="btn" href="eventos_publicos_admin.php?crear=1">
        ➕ Nuevo evento
    </a>

    <br><br>

    <table>
        <tr>
            <th>Orden</th>
            <th>Título</th>
            <th>Código</th>
            <th>Carpeta</th>
            <th>Inicio</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>

        <?php while ($evento = $eventos->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <td><?= (int) $evento['orden'] ?></td>
                <td><?= e($evento['titulo']) ?></td>
                <td><?= e($evento['codigo']) ?></td>
                <td><?= e($evento['carpeta_imagenes']) ?></td>
                <td><?= $evento['mostrar_inicio'] ? '✅ Sí' : 'No' ?></td>
                <td><?= $evento['activo'] ? '🟢 Activo' : '🔴 Inactivo' ?></td>
                <td>
                    <a class="btn-secondary"
                        href="eventos_publicos_admin.php?editar=<?= (int) $evento['id'] ?>">
                        Editar
                    </a>

                    |
                    <a class="btn-secondary"
                        href="evento.php?codigo=<?= e($evento['codigo']) ?>"
                        target="_blank">
                        Ver público
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>