<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<h1>✏️ Ajustar Cuenta</h1>

<div class="panel">
    <p><strong>Alumno:</strong> <?= e($cuenta['alumno']) ?></p>
    <p><strong>Periodo:</strong> <?= e($cuenta['periodo']) ?></p>
    <p><strong>Concepto:</strong> <?= e(ucfirst($cuenta['concepto'])) ?></p>
    <p><strong>Monto actual:</strong> $<?= number_format((int) $cuenta['monto_total'], 0, ',', '.') ?></p>
    <p><strong>Pagado:</strong> $<?= number_format((int) $cuenta['monto_pagado'], 0, ',', '.') ?></p>
</div>

<form method="POST" action="cuentas.php" class="panel">

    <input type="hidden" name="ajustar_cuenta" value="1">
    <input type="hidden" name="id" value="<?= (int) $cuenta['id'] ?>">

    <label>Nuevo monto a cobrar</label><br>
    <input
        type="number"
        name="monto_total"
        value="<?= (int) $cuenta['monto_total'] ?>"
        min="<?= (int) $cuenta['monto_pagado'] ?>"
        required>

    <br><br>

    <label>Motivo del ajuste</label><br>
    <textarea name="motivo_ajuste" rows="5" required><?= e($cuenta['motivo_ajuste'] ?? '') ?></textarea>

    <br><br>

    <button class="btn" type="submit">Guardar ajuste</button>
    <a class="btn-secondary" href="cuentas.php">Cancelar</a>

</form>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>