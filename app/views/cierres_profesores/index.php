<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">

    <h1>📅 Cierres Mensuales de Profesores</h1>

    <form method="GET">

        <label>Periodo</label>

        <input
            type="month"
            name="periodo"
            value="<?= e($periodo) ?>">

        <button class="btn">
            Ver período
        </button>

    </form>

    <br>

    <form method="POST">

        <input type="hidden" name="generar" value="1">

        <input
            type="hidden"
            name="periodo"
            value="<?= e($periodo) ?>">

        <button class="btn">
            ⚡ Generar cierres mensuales
        </button>

    </form>

    <br>

    <table>

        <tr>

            <th>Código</th>

            <th>Profesor</th>

            <th>Monto clases</th>

            <th>Líquido contrato</th>

            <th>Boleta</th>

            <th>Retención</th>

            <th>Total depósito</th>

            <th>Estado</th>

            <th>Acciones</th>

        </tr>

        <?php while ($c = $cierres->fetch(PDO::FETCH_ASSOC)): ?>

            <tr>

                <td><?= e($c['codigo']) ?></td>

                <td><?= e($c['profesor']) ?></td>

                <td>
                    $<?= number_format($c['monto_clases'], 0, ',', '.') ?>
                </td>

                <td>
                    $<?= number_format($c['liquido_contrato'], 0, ',', '.') ?>
                </td>

                <td>
                    $<?= number_format($c['monto_boleta'], 0, ',', '.') ?>
                </td>

                <td>
                    $<?= number_format($c['retencion_monto'], 0, ',', '.') ?>
                </td>

                <td>
                    <strong>
                        $<?= number_format($c['total_deposito'], 0, ',', '.') ?>
                    </strong>
                </td>

                <td>

                    <?= $c['estado_pago'] === 'pagado'
                        ? '🟢 Pagado'
                        : '🟡 Pendiente' ?>

                </td>

                <td>

                    <a class="btn-secondary"
                        href="cierre_profesor.php?id=<?= (int)$c['id'] ?>">
                        Abrir
                    </a>

                </td>

            </tr>

        <?php endwhile; ?>

    </table>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>