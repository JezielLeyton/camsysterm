<?php
$tituloDocumento = 'Recibo de Pago';
$codigoDocumento = 'RP-' . date('Y') . '-' . str_pad((int) $pago['id'], 5, '0', STR_PAD_LEFT);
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
        <strong>N° Recibo:</strong> <?= e($codigoDocumento) ?><br>
        <strong>Fecha de pago:</strong> <?= e(date('d-m-Y H:i', strtotime($pago['fecha']))) ?><br>
        <strong>Método de pago:</strong> <?= e(ucfirst($pago['metodo'])) ?><br>
    </div>

    <div class="box">
        <strong>Alumno/a:</strong> <?= e($pago['alumno']) ?><br>
        <strong>RUT alumno/a:</strong> <?= e($pago['alumno_rut']) ?><br>
        <strong>Email:</strong> <?= e($pago['alumno_email']) ?><br>
        <strong>Teléfono:</strong> <?= e($pago['alumno_telefono']) ?><br>

        <?php if (!empty($apoderado)): ?>
            <br>
            <strong>Apoderado/a:</strong> <?= e($apoderado['nombre']) ?><br>
            <strong>RUT apoderado/a:</strong> <?= e($apoderado['rut']) ?><br>
            <strong>Teléfono apoderado/a:</strong> <?= e($apoderado['telefono']) ?><br>
        <?php endif; ?>
    </div>

    <table>
        <tr>
            <th>Concepto</th>
            <th>Periodo</th>
            <th>Monto total cuenta</th>
            <th>Monto pagado</th>
        </tr>
        <tr>
            <td><?= e(ucfirst($pago['concepto'])) ?></td>
            <td><?= e($pago['periodo']) ?></td>
            <td>$<?= number_format((int) $pago['monto_total'], 0, ',', '.') ?></td>
            <td>$<?= number_format((int) $pago['monto'], 0, ',', '.') ?></td>
        </tr>
    </table>

    <p style="text-align:right; font-size:16px; font-weight:bold; margin-top:20px;">
        Total pagado: $<?= number_format((int) $pago['monto'], 0, ',', '.') ?>
    </p>

    <div class="firma">
        <div class="linea"></div>
        MIGUEL CEBALLOS GAJARDO<br>
        Representante<br>
        Centro de Aprendizaje Musical
    </div>

    <?php require __DIR__ . '/../pdf/footer.php'; ?>

</body>

</html>