<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">

    <h1>🏦 Administrar AFP</h1>

    <a class="btn" href="afp.php?crear=1">
        ➕ Nueva AFP
    </a>

    <br><br>

    <table>

        <tr>
            <th>Nombre</th>
            <th>Porcentaje</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>

        <?php while ($afp = $afps->fetch(PDO::FETCH_ASSOC)): ?>

            <tr>

                <td><?= e($afp['nombre']) ?></td>

                <td>
                    <?= number_format($afp['porcentaje'], 2, ',', '.') ?>%
                </td>

                <td>
                    <?= $afp['activa']
                        ? '🟢 Activa'
                        : '🔴 Inactiva' ?>
                </td>

                <td>

                    <a class="btn-secondary"
                        href="afp.php?editar=<?= (int)$afp['id'] ?>">
                        Editar
                    </a>

                </td>

            </tr>

        <?php endwhile; ?>

    </table>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>