<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">

    <h1>📄 Detalle de deuda</h1>

    <a class="btn-secondary" href="morosos.php">
        ⬅ Volver
    </a>

    <br><br>

    <table border="1" cellpadding="10">

        <tr>
            <th>Periodo</th>
            <th>Concepto</th>
            <th>Total</th>
            <th>Pagado</th>
            <th>Saldo</th>
            <th>Vencimiento</th>
            <th>Estado</th>
        </tr>

        <?php foreach ($cuentas as $c): ?>

            <?php
            $saldo = (int) $c['monto_total'] - (int) $c['monto_pagado'];
            ?>

            <tr>

                <td><?= e($c['periodo']) ?></td>

                <td><?= e(ucfirst($c['concepto'])) ?></td>

                <td>
                    $<?= number_format((int) $c['monto_total'], 0, ',', '.') ?>
                </td>

                <td>
                    $<?= number_format((int) $c['monto_pagado'], 0, ',', '.') ?>
                </td>

                <td>
                    $<?= number_format($saldo, 0, ',', '.') ?>
                </td>

                <td><?= e($c['fecha_vencimiento']) ?></td>

                <td><?= e($c['estado']) ?></td>

            </tr>

        <?php endforeach; ?>

    </table>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>