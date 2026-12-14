<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<link rel="stylesheet" href="/css/styles_tesoreria.css">

<div class="tesoreria-page">

    <section class="tesoreria-header">
        <div>
            <a class="tesoreria-back" href="/tesoreria.php">
                ← Volver a Tesorería
            </a>

            <h1>⇄ Transferir entre fondos</h1>
            <p>Mueve dinero entre cuentas sin alterar el saldo total.</p>
        </div>
    </section>

    <?php if (!empty($error)): ?>
        <div class="tesoreria-alert tesoreria-alert--error">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <form
        class="tesoreria-transfer-card"
        method="POST"
        action="/tesoreria.php">

        <input type="hidden" name="transferir" value="1">

        <div class="tesoreria-transfer-grid">

            <div>
                <label for="cuenta_origen_id">Cuenta de origen</label>

                <select
                    id="cuenta_origen_id"
                    name="cuenta_origen_id"
                    required>

                    <option value="">Seleccionar cuenta</option>

                    <?php foreach ($cuentas as $cuenta): ?>
                        <option value="<?= (int) $cuenta['id'] ?>">
                            <?= e($cuenta['nombre']) ?>
                            ·
                            $<?= number_format(
                                (int) $cuenta['saldo_actual'],
                                0,
                                ',',
                                '.'
                            ) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="tesoreria-transfer-arrow">→</div>

            <div>
                <label for="cuenta_destino_id">Cuenta de destino</label>

                <select
                    id="cuenta_destino_id"
                    name="cuenta_destino_id"
                    required>

                    <option value="">Seleccionar cuenta</option>

                    <?php foreach ($cuentas as $cuenta): ?>
                        <option value="<?= (int) $cuenta['id'] ?>">
                            <?= e($cuenta['nombre']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

        </div>

        <label for="monto">Monto</label>
        <input
            id="monto"
            type="number"
            name="monto"
            min="1"
            required>

        <label for="fecha">Fecha</label>
        <input
            id="fecha"
            type="date"
            name="fecha"
            value="<?= e(date('Y-m-d')) ?>"
            required>

        <label for="concepto">Concepto</label>
        <input
            id="concepto"
            type="text"
            name="concepto"
            value="Transferencia entre fondos"
            maxlength="150"
            required>

        <label for="observacion">Observación</label>
        <textarea
            id="observacion"
            name="observacion"
            rows="4"
            placeholder="Ej: Aporte del excedente mensual al fondo de contingencia"></textarea>

        <div class="tesoreria-transfer-actions">
            <button class="btn" type="submit">
                Realizar transferencia
            </button>

            <a class="btn-secondary" href="/tesoreria.php">
                Cancelar
            </a>
        </div>
    </form>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>
