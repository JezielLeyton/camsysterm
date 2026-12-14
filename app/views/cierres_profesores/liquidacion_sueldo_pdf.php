<?php
$tituloDocumento = 'Liquidación de Sueldo';
$codigoDocumento = $cierre['codigo'];

$sueldoBase = (int) ($cierre['sueldo_base'] ?? 0);
$gratificacionPorcentaje = (float) ($cierre['gratificacion_porcentaje'] ?? 25);
$gratificacion = (int) round($sueldoBase * ($gratificacionPorcentaje / 100));
$imponible = $sueldoBase + $gratificacion;

$afpPorcentaje = (float) ($cierre['afp_porcentaje'] ?? 0);
$saludPorcentaje = (float) ($cierre['salud_porcentaje'] ?? 7);
$cesantiaPorcentaje = (float) ($cierre['seguro_cesantia_porcentaje'] ?? 0.6);

$descuentoAfp = (int) round($imponible * ($afpPorcentaje / 100));
$descuentoSalud = (int) round($imponible * ($saludPorcentaje / 100));
$descuentoCesantia = (int) round($imponible * ($cesantiaPorcentaje / 100));

$totalDescuentos = $descuentoAfp + $descuentoSalud + $descuentoCesantia;
$liquido = (int) $cierre['liquido_contrato'];
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <?php require __DIR__ . '/../pdf/styles.php'; ?>
</head>

<body>

    <?php require __DIR__ . '/../pdf/header.php'; ?>

    <h2 style="text-align:center;">
        LIQUIDACIÓN DE SUELDO MES <?= e(strtoupper(date('m-Y', strtotime($cierre['periodo'] . '-01')))) ?>
    </h2>

    <div class="box">
        <strong>Trabajador:</strong> <?= e($cierre['profesor']) ?><br>
        <strong>RUT:</strong> <?= e($cierre['profesor_rut']) ?><br>
        <strong>Periodo:</strong> <?= e($cierre['periodo']) ?><br>
        <strong>Fecha emisión:</strong> <?= e(date('d-m-Y')) ?><br>
        <strong>Fecha ingreso:</strong>
        <?= !empty($cierre['fecha_ingreso_laboral']) ? e(date('d-m-Y', strtotime($cierre['fecha_ingreso_laboral']))) : 'No registrada' ?>
    </div>

    <table>
        <tr>
            <th>Haberes</th>
            <th>Monto</th>
            <th>Descuentos</th>
            <th>Monto</th>
        </tr>

        <tr>
            <td>Sueldo base mensual</td>
            <td>$<?= number_format($sueldoBase, 0, ',', '.') ?></td>
            <td>AFP <?= e($cierre['afp_nombre'] ?? '-') ?> <?= e($afpPorcentaje) ?>%</td>
            <td>$<?= number_format($descuentoAfp, 0, ',', '.') ?></td>
        </tr>

        <tr>
            <td>Gratificación <?= e($gratificacionPorcentaje) ?>%</td>
            <td>$<?= number_format($gratificacion, 0, ',', '.') ?></td>
            <td>Salud <?= e($saludPorcentaje) ?>%</td>
            <td>$<?= number_format($descuentoSalud, 0, ',', '.') ?></td>
        </tr>

        <tr>
            <td><strong>Total remuneración imponible</strong></td>
            <td><strong>$<?= number_format($imponible, 0, ',', '.') ?></strong></td>
            <td>Seguro cesantía <?= e($cesantiaPorcentaje) ?>%</td>
            <td>$<?= number_format($descuentoCesantia, 0, ',', '.') ?></td>
        </tr>

        <tr>
            <td>Asignación colación</td>
            <td>$0</td>
            <td><strong>Total descuentos</strong></td>
            <td><strong>$<?= number_format($totalDescuentos, 0, ',', '.') ?></strong></td>
        </tr>

        <tr>
            <td>Asignación movilización</td>
            <td>$0</td>
            <td>Anticipos de sueldo</td>
            <td>$0</td>
        </tr>

        <tr>
            <th>Total haber</th>
            <th>$<?= number_format($imponible, 0, ',', '.') ?></th>
            <th>Total líquido a pagar</th>
            <th>$<?= number_format($liquido, 0, ',', '.') ?></th>
        </tr>
    </table>

    <p style="margin-top:25px; text-align:justify;">
        Certifico que he recibido de Centro de Aprendizaje Musical la suma de
        $<?= number_format($liquido, 0, ',', '.') ?>, correspondiente a la presente liquidación
        de sueldo, a mi entera satisfacción.
    </p>

    <table class="firma">
        <tr>
            <td>
                <div class="linea"></div>
                Firma del empleador
            </td>
            <td>
                <div class="linea"></div>
                Firma del trabajador
            </td>
        </tr>
    </table>

    <?php require __DIR__ . '/../pdf/footer.php'; ?>

</body>

</html>