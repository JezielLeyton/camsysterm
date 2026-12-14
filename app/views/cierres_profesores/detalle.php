<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<?php
$tipoPago = $cierre['tipo_pago'] ?? null;

$requiereLiquidacion = in_array($tipoPago, [
    'contrato_boleta',
    'sueldo_fijo'
], true);

$requiereBoleta = false;

if ($tipoPago === 'solo_boleta') {
    $requiereBoleta = true;
}

if ($tipoPago === 'contrato_boleta' && (int) $cierre['monto_boleta'] > 0) {
    $requiereBoleta = true;
}
?>

<div class="panel">

    <h1>📅 Cierre mensual profesor</h1>

    <a class="btn-secondary" href="cierres_profesores.php?periodo=<?= e($cierre['periodo']) ?>">
        ⬅ Volver a cierres
    </a>

    <hr>

    <h2><?= e($cierre['profesor']) ?></h2>

    <p>
        <strong>Código:</strong> <?= e($cierre['codigo']) ?><br>
        <strong>Periodo:</strong> <?= e($cierre['periodo']) ?><br>
        <strong>RUT:</strong> <?= e($cierre['profesor_rut']) ?><br>
        <strong>Estado:</strong>
        <?= $cierre['estado_pago'] === 'pagado' ? '🟢 Pagado' : '🟡 Pendiente' ?>
    </p>

    <hr>

    <h2>💰 Resumen del cierre</h2>

    <table border="1" cellpadding="10">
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
            <td>Monto boleta honorarios</td>
            <td>$<?= number_format((int) $cierre['monto_boleta'], 0, ',', '.') ?></td>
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

    <hr>

    <h2>🎵 Detalle de clases</h2>

    <?php if ($horas): ?>

        <table border="1" cellpadding="10">
            <tr>
                <th>Detalle</th>
                <th>Programado</th>
                <th>Pagado</th>
                <th>Observación</th>
            </tr>

            <?php while ($h = $horas->fetch(PDO::FETCH_ASSOC)): ?>
                <tr>
                    <td><?= e($h['descripcion']) ?></td>
                    <td>$<?= number_format((int) $h['monto_programado'], 0, ',', '.') ?></td>
                    <td>$<?= number_format((int) $h['monto_pagado'], 0, ',', '.') ?></td>
                    <td><?= !empty($h['ajustada']) ? e($h['motivo_ajuste']) : '-' ?></td>
                </tr>
            <?php endwhile; ?>
        </table>

    <?php else: ?>

        <p>Este cierre corresponde a personal sin clases asociadas.</p>

    <?php endif; ?>

    <hr>
    <?php if ($requiereBoleta): ?>
        <h2>🧾 Boleta de honorarios</h2>

        <?php if ($cierre['estado_pago'] === 'pagado'): ?>

            <p>
                <strong>N° boleta:</strong> <?= e($cierre['boleta_numero'] ?? '-') ?><br>
                <strong>Fecha:</strong> <?= e($cierre['boleta_fecha'] ?? '-') ?><br>
                <strong>Monto:</strong>
                $<?= number_format((int) ($cierre['boleta_monto'] ?? 0), 0, ',', '.') ?>
            </p>

        <?php else: ?>

            <form method="POST" action="cierre_profesor.php?id=<?= (int) $cierre['id'] ?>">
                <input type="hidden" name="guardar_boleta" value="1">
                <input type="hidden" name="id" value="<?= (int) $cierre['id'] ?>">

                <label>Número de boleta</label>
                <input type="text" name="boleta_numero" value="<?= e($cierre['boleta_numero'] ?? '') ?>">

                <label>Fecha boleta</label>
                <input type="date" name="boleta_fecha" value="<?= e($cierre['boleta_fecha'] ?? '') ?>">

                <label>Monto boleta</label>
                <input type="number" name="boleta_monto" value="<?= (int) ($cierre['boleta_monto'] ?? $cierre['monto_boleta']) ?>">

                <br><br>

                <button class="btn" type="submit">Guardar boleta</button>
            </form>

        <?php endif; ?>

    <?php else: ?>

        <h2>🧾 Boleta de honorarios</h2>
        <p>Este cierre no requiere boleta de honorarios.</p>

    <?php endif; ?>

    <hr>

    <h2>💳 Pago</h2>

    <?php if ($cierre['estado_pago'] === 'pagado'): ?>

        <p>
            <strong>Fecha pago:</strong> <?= e($cierre['pago_fecha'] ?? '-') ?><br>
            <strong>Banco:</strong> <?= e($cierre['pago_banco'] ?? '-') ?><br>
            <strong>N° operación:</strong> <?= e($cierre['pago_numero_operacion'] ?? '-') ?><br>
            <strong>Observación:</strong> <?= e($cierre['pago_observacion'] ?? '-') ?><br>
            <strong>Gasto generado:</strong>
            <?= !empty($cierre['gasto_id']) ? 'ID ' . (int) $cierre['gasto_id'] : '-' ?>
        </p>

    <?php else: ?>

        <form method="POST" action="cierre_profesor.php?id=<?= (int) $cierre['id'] ?>">
            <input type="hidden" name="registrar_pago" value="1">
            <input type="hidden" name="id" value="<?= (int) $cierre['id'] ?>">

            <label>Fecha pago</label>
            <input type="date" name="pago_fecha" value="<?= date('Y-m-d') ?>" required>

            <label>Banco</label>
            <input type="text" name="pago_banco">

            <label>N° operación</label>
            <input type="text" name="pago_numero_operacion">

            <label>Observación</label>
            <textarea name="pago_observacion" rows="3"></textarea>

            <br><br>

            <button class="btn" type="submit"
                onclick="return confirm('¿Registrar este cierre como pagado?')">
                Registrar pago
            </button>
        </form>

    <?php endif; ?>

    <hr>

    <h2>📄 Documentos</h2>

    <?php if ($requiereLiquidacion): ?>
        <a class="btn-secondary"
            href="cierre_profesor.php?id=<?= (int) $cierre['id'] ?>&liquidacion_pdf=1"
            target="_blank">
            📄 Liquidación sueldo PDF
        </a>
    <?php endif; ?>

    <?php if ($requiereBoleta): ?>
        <a class="btn-secondary"
            href="cierre_profesor.php?id=<?= (int) $cierre['id'] ?>&resumen_boleta_pdf=1"
            target="_blank">
            🧾 Resumen boleta PDF
        </a>
    <?php endif; ?>

    <?php if (!$requiereLiquidacion && !$requiereBoleta): ?>
        <p>No hay documentos disponibles para este tipo de cierre.</p>
    <?php endif; ?>

    <hr>

    <h2>🕘 Historial</h2>

    <table border="1" cellpadding="10">
        <tr>
            <th>Fecha</th>
            <th>Acción</th>
            <th>Detalle</th>
        </tr>

        <?php while ($h = $historial->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <td><?= e($h['creado_en']) ?></td>
                <td><?= e($h['accion']) ?></td>
                <td><?= e($h['detalle'] ?? '-') ?></td>
            </tr>
        <?php endwhile; ?>
    </table>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>