<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">

    <h1>✏️ Ajustar pago profesor</h1>

    <p><strong>Profesor:</strong> <?= e($detalle['profesor']) ?></p>
    <p><strong>Detalle:</strong> <?= e($detalle['descripcion']) ?></p>
    <p><strong>Monto programado:</strong> $<?= number_format((int) $detalle['monto_programado'], 0, ',', '.') ?></p>

    <form method="POST" action="horas_profesores.php">

        <input type="hidden" name="ajustar" value="1">
        <input type="hidden" name="id" value="<?= (int) $detalle['id'] ?>">
        <input type="hidden" name="periodo" value="<?= e($detalle['periodo']) ?>">

        <label>Monto a pagar</label>
        <input
            type="number"
            name="monto_pagado"
            value="<?= (int) $detalle['monto_pagado'] ?>"
            min="0"
            max="<?= (int) $detalle['monto_programado'] ?>"
            required>

        <label>Motivo del ajuste</label>
        <textarea name="motivo_ajuste" rows="4" required><?= e($detalle['motivo_ajuste'] ?? '') ?></textarea>

        <br><br>

        <button class="btn" type="submit">Guardar ajuste</button>

        <a class="btn-secondary"
            href="horas_profesores.php?detalle=<?= (int) $detalle['profesor_id'] ?>&periodo=<?= e($detalle['periodo']) ?>">
            Cancelar
        </a>

    </form>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>