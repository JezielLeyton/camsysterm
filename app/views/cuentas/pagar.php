<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<h1>💵 Registrar Pago</h1>

<?php
$saldo = (int) $cuenta['monto_total'] - (int) $cuenta['monto_pagado'];
?>

<div class="panel">
    <p><strong>Alumno:</strong> <?= e($cuenta['alumno']) ?></p>
    <p><strong>Periodo:</strong> <?= e($cuenta['periodo']) ?></p>
    <p><strong>Concepto:</strong> <?= e(ucfirst($cuenta['concepto'])) ?></p>
    <p><strong>Total:</strong> $<?= number_format((int) $cuenta['monto_total'], 0, ',', '.') ?></p>
    <p><strong>Pagado:</strong> $<?= number_format((int) $cuenta['monto_pagado'], 0, ',', '.') ?></p>
    <p><strong>Saldo:</strong> $<?= number_format($saldo, 0, ',', '.') ?></p>
</div>

<form method="POST" action="pagos.php" class="panel">

    <input type="hidden" name="pagar" value="1">
    <input type="hidden" name="cuenta_id" value="<?= (int) $cuenta['id'] ?>">

    <label>Monto a pagar</label><br>
    <input
        type="number"
        name="monto"
        value="<?= $saldo ?>"
        min="1"
        max="<?= $saldo ?>"
        required>

    <br><br>

    <label>Método</label><br>
    <select name="metodo">
        <option value="efectivo">Efectivo</option>
        <option value="transferencia">Transferencia</option>
        <option value="debito">Débito</option>
        <option value="credito">Crédito</option>
    </select>

    <br><br>

    <button class="btn" type="submit">Registrar pago</button>
    <a class="btn-secondary" href="cuentas.php">Cancelar</a>

</form>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>