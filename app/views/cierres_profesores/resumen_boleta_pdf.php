<?php
$tituloDocumento = 'Resumen Boleta de Honorarios';
$codigoDocumento = $cierre['codigo'];
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <?php require __DIR__ . '/../pdf/styles.php'; ?>
</head>

<body>

    <?php require __DIR__ . '/../pdf/header.php'; ?>

    <h2 style="text-align:center;">RESUMEN PARA EMISIÓN DE BOLETA DE HONORARIOS</h2>

    <div class="box">
        <strong>Profesor:</strong> <?= e($cierre['profesor']) ?><br>
        <strong>RUT:</strong> <?= e($cierre['profesor_rut']) ?><br>
        <strong>Periodo:</strong> <?= e($cierre['periodo']) ?><br>
        <strong>Fecha emisión:</strong> <?= date('d-m-Y') ?><br>
    </div>

    <h2>Detalle de clases</h2>

    <table>
        <tr>
            <th>Concepto</th>
            <th>Monto pagado</th>
            <th>Observación</th>
        </tr>

        <?php $horasPdf = $controller->horas((int) $cierre['id']); ?>

        <?php while ($h = $horasPdf->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <td><?= e($h['descripcion']) ?></td>
                <td>$<?= number_format((int) $h['monto_pagado'], 0, ',', '.') ?></td>
                <td><?= !empty($h['ajustada']) ? e($h['motivo_ajuste']) : '-' ?></td>
            </tr>
        <?php endwhile; ?>
    </table>

    <h2>Resumen económico</h2>

    <table>
        <tr>
            <th>Concepto</th>
            <th>Monto</th>
        </tr>

        <tr>
            <td>Monto generado por clases</td>
            <td>$<?= number_format((int) $cierre['monto_clases'], 0, ',', '.') ?></td>
        </tr>

        <tr>
            <td>Líquido contrato</td>
            <td>$<?= number_format((int) $cierre['liquido_contrato'], 0, ',', '.') ?></td>
        </tr>

        <tr>
            <td><strong>Monto que debe emitir en boleta</strong></td>
            <td><strong>$<?= number_format((int) $cierre['monto_boleta'], 0, ',', '.') ?></strong></td>
        </tr>

        <tr>
            <td>Retención <?= e($cierre['retencion_porcentaje']) ?>%</td>
            <td>-$<?= number_format((int) $cierre['retencion_monto'], 0, ',', '.') ?></td>
        </tr>

        <tr>
            <td>Líquido boleta</td>
            <td>$<?= number_format((int) $cierre['liquido_boleta'], 0, ',', '.') ?></td>
        </tr>

        <tr>
            <th>Total a depositar</th>
            <th>$<?= number_format((int) $cierre['total_deposito'], 0, ',', '.') ?></th>
        </tr>
    </table>

    <div class="box">
        <strong>Indicación:</strong><br>
        El profesor debe emitir una Boleta de Honorarios por
        <strong>$<?= number_format((int) $cierre['monto_boleta'], 0, ',', '.') ?></strong>.
        Una vez emitida, debe informar el número de boleta a Secretaría.
    </div>

    <?php if (!empty($cierre['boleta_numero'])): ?>
        <h2>Boleta registrada</h2>

        <div class="box">
            <strong>N° Boleta:</strong> <?= e($cierre['boleta_numero']) ?><br>
            <strong>Fecha:</strong> <?= e($cierre['boleta_fecha']) ?><br>
            <strong>Monto:</strong> $<?= number_format((int) $cierre['boleta_monto'], 0, ',', '.') ?><br>
        </div>
    <?php endif; ?>

    <p style="font-size:11px; margin-top:25px;">
        Este documento es un resumen interno de CAM y no reemplaza la boleta de honorarios emitida ante el SII.
    </p>

    <?php require __DIR__ . '/../pdf/footer.php'; ?>

</body>

</html>