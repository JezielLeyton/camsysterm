<?php
$tituloDocumento = 'Estado de Cuenta';
$codigoDocumento = 'EC-' . (int) $anio . '-' . str_pad((int) $alumno['id'], 5, '0', STR_PAD_LEFT);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <?php require __DIR__ . '/../pdf/styles.php'; ?>
</head>

<body>

    <?php require __DIR__ . '/../pdf/header.php'; ?>

    <div class="box">
        <strong>Alumno/a:</strong> <?= e($alumno['nombre']) ?><br>
        <strong>Teléfono:</strong> <?= e($alumno['telefono']) ?><br>
        <strong>Fecha de inicio:</strong> <?= e($alumno['fecha_inicio'] ?: 'No definida') ?><br>
        <strong>Fecha emisión:</strong> <?= date('d-m-Y') ?>
    </div>

    <table>
        <tr>
            <th>Total cargado</th>
            <th>Total pagado</th>
            <th>Saldo pendiente</th>
        </tr>
        <tr>
            <td>$<?= number_format((int) $total_cargado, 0, ',', '.') ?></td>
            <td>$<?= number_format((int) $total_pagado, 0, ',', '.') ?></td>
            <td>$<?= number_format((int) $saldo_total, 0, ',', '.') ?></td>
        </tr>
    </table>

    <h2>Detalle de cuentas</h2>

    <table>
        <tr>
            <th>Periodo</th>
            <th>Concepto</th>
            <th>Total</th>
            <th>Pagado</th>
            <th>Saldo</th>
            <th>Estado</th>
        </tr>

        <?php foreach ($cuentas as $c): ?>
            <?php $saldo = (int) $c['monto_total'] - (int) $c['monto_pagado']; ?>
            <tr>
                <td><?= e($c['periodo']) ?></td>
                <td><?= e(ucfirst($c['concepto'])) ?></td>
                <td>$<?= number_format((int) $c['monto_total'], 0, ',', '.') ?></td>
                <td>$<?= number_format((int) $c['monto_pagado'], 0, ',', '.') ?></td>
                <td>$<?= number_format((int) $saldo, 0, ',', '.') ?></td>
                <td class="<?= e($c['estado']) ?>"><?= e(ucfirst($c['estado'])) ?></td>
            </tr>
        <?php endforeach; ?>

        <tr class="total">
            <td colspan="2">Totales</td>
            <td>$<?= number_format((int) $total_cargado, 0, ',', '.') ?></td>
            <td>$<?= number_format((int) $total_pagado, 0, ',', '.') ?></td>
            <td>$<?= number_format((int) $saldo_total, 0, ',', '.') ?></td>
            <td></td>
        </tr>
    </table>

    <?php if ((int) $saldo_total > 0): ?>
        <p class="pendiente">
            Este estado de cuenta registra un saldo pendiente de
            $<?= number_format((int) $saldo_total, 0, ',', '.') ?>.
        </p>
    <?php else: ?>
        <p class="pagado">
            Este estado de cuenta no registra saldo pendiente.
        </p>
    <?php endif; ?>

    <?php require __DIR__ . '/../pdf/footer.php'; ?>

</body>

</html>