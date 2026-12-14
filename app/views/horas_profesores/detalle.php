<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">

    <h1>📄 Detalle profesor</h1>

    <a class="btn-secondary" href="horas_profesores.php?periodo=<?= e($periodo) ?>">
        ⬅ Volver
    </a>

    <br><br>

    <table border="1" cellpadding="10">
        <tr>
            <th>Descripción</th>
            <th>Monto programado</th>
            <th>Monto a pagar</th>
            <th>Ajuste</th>
            <th>Observación</th>
            <th>Acciones</th>
        </tr>

        <?php $totalProgramado = 0; ?>
        <?php $totalPagado = 0; ?>
        <?php $hayRegistros = false; ?>

        <?php while ($d = $detalles->fetch(PDO::FETCH_ASSOC)): ?>
            <?php
            $hayRegistros = true;
            $totalProgramado += (int) $d['monto_programado'];
            $totalPagado += (int) $d['monto_pagado'];
            ?>

            <tr>
                <td><?= e($d['descripcion']) ?></td>
                <td>$<?= number_format((int) $d['monto_programado'], 0, ',', '.') ?></td>
                <td>$<?= number_format((int) $d['monto_pagado'], 0, ',', '.') ?></td>
                <td><?= !empty($d['ajustada']) ? '⚠️ Sí' : '-' ?></td>
                <td><?= e($d['motivo_ajuste'] ?: '-') ?></td>
                <td>
                    <a class="btn-ajustar"
                        href="horas_profesores.php?ajustar=<?= (int) $d['id'] ?>&periodo=<?= e($periodo) ?>">
                        ✏️ Ajustar
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>

        <?php if (!$hayRegistros): ?>
            <tr>
                <td colspan="6">No hay registros para este profesor en este periodo.</td>
            </tr>
        <?php else: ?>
            <tr>
                <th>Total</th>
                <th>$<?= number_format($totalProgramado, 0, ',', '.') ?></th>
                <th>$<?= number_format($totalPagado, 0, ',', '.') ?></th>
                <th colspan="3"></th>
            </tr>
        <?php endif; ?>
    </table>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>