<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">

    <h1>📅 Días de clases</h1>

    <p>
        Desde aquí puedes habilitar o deshabilitar los días en que la
        academia imparte clases.
    </p>

    <table>

        <tr>
            <th>Orden</th>
            <th>Día</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>

        <?php while ($dia = $dias->fetch(PDO::FETCH_ASSOC)): ?>

            <tr>

                <td><?= (int)$dia['orden'] ?></td>

                <td><?= ucfirst(e($dia['nombre'])) ?></td>

                <td>

                    <?php if ($dia['activo']): ?>

                        🟢 Activo

                    <?php else: ?>

                        🔴 Inactivo

                    <?php endif; ?>

                </td>

                <td>

                    <a class="btn-secondary"
                        href="dias_clases.php?editar=<?= (int)$dia['id'] ?>">
                        Editar
                    </a>

                </td>

            </tr>

        <?php endwhile; ?>

    </table>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>