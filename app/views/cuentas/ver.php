<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<h1>👁 Detalle de Cuenta</h1>

<?php
$saldo = (int) $cuenta['monto_total'] - (int) $cuenta['monto_pagado'];
?>

<div class="panel">

    <p><strong>Alumno:</strong> <?= e($cuenta['alumno']) ?></p>

    <p><strong>Periodo:</strong> <?= e($cuenta['periodo']) ?></p>

    <p><strong>Concepto:</strong> <?= e(ucfirst($cuenta['concepto'])) ?></p>

    <p>
        <strong>Monto original:</strong>
        $<?= number_format((int) ($cuenta['monto_original'] ?? $cuenta['monto_total']), 0, ',', '.') ?>
    </p>

    <p>
        <strong>Monto actual:</strong>
        $<?= number_format((int) $cuenta['monto_total'], 0, ',', '.') ?>
    </p>

    <p>
        <strong>Pagado:</strong>
        $<?= number_format((int) $cuenta['monto_pagado'], 0, ',', '.') ?>
    </p>

    <p>
        <strong>Saldo:</strong>
        $<?= number_format($saldo, 0, ',', '.') ?>
    </p>

    <p>
        <strong>Estado:</strong>
        <?= e($cuenta['estado']) ?>
    </p>

    <?php if (!empty($cuenta['ajustada'])): ?>

        <p><strong>Ajuste:</strong> Sí</p>

        <p>
            <strong>Motivo:</strong>
            <?= e($cuenta['motivo_ajuste']) ?>
        </p>

    <?php endif; ?>

</div>

<h2>💳 Pagos registrados</h2>

<table border="1" cellpadding="10">

    <tr>
        <th>Fecha</th>
        <th>Monto</th>
        <th>Método</th>
        <th>Recibo</th>
    </tr>

    <?php if (empty($pagos)): ?>

        <tr>
            <td colspan="4">Sin pagos registrados</td>
        </tr>

    <?php else: ?>

        <?php foreach ($pagos as $p): ?>

            <tr>

                <td><?= e($p['fecha']) ?></td>

                <td>
                    $<?= number_format((int) $p['monto'], 0, ',', '.') ?>
                </td>

                <td><?= e(ucfirst($p['metodo'])) ?></td>

                <td>
                    <a class="btn-pdf"
                        href="pagos.php?recibo=<?= (int) $p['id'] ?>"
                        target="_blank">
                        📄 Recibo
                    </a>
                </td>

            </tr>

        <?php endforeach; ?>

    <?php endif; ?>

</table>

<br>

<?php if ($cuenta['estado'] !== 'pagado' && $saldo > 0): ?>

    <a class="btn"
        href="cuentas.php?pagar=<?= (int) $cuenta['id'] ?>">
        💵 Pagar
    </a>

    <a class="btn-ajustar"
        href="cuentas.php?ajustar=<?= (int) $cuenta['id'] ?>">
        ✏️ Ajustar
    </a>

<?php endif; ?>

<a class="btn-secondary" href="cuentas.php">
    ⬅ Volver
</a>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>