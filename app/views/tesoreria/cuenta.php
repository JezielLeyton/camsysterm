<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<link rel="stylesheet" href="/css/styles_tesoreria.css">

<div class="tesoreria-page">

    <section class="tesoreria-header">
        <div>
            <a class="tesoreria-back" href="/tesoreria.php">
                ← Volver a Tesorería
            </a>

            <h1><?= e($cuenta['nombre']) ?></h1>
            <p><?= e($cuenta['descripcion'] ?? '') ?></p>
        </div>

        <div class="tesoreria-saldo-detalle">
            <span>Saldo actual</span>
            <strong>
                $<?= number_format(
                    (int) $cuenta['saldo_actual'],
                    0,
                    ',',
                    '.'
                ) ?>
            </strong>
        </div>
    </section>

    <?php if (!empty($error)): ?>
        <div class="tesoreria-alert tesoreria-alert--error">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <?php if (getString('guardado')): ?>
        <div class="tesoreria-alert tesoreria-alert--success">
            Movimiento registrado correctamente.
        </div>
    <?php endif; ?>

    <section class="tesoreria-operaciones-grid">

        <form
            class="tesoreria-operation-card tesoreria-operation-card--entrada"
            method="POST"
            action="/tesoreria.php">

            <input type="hidden" name="registrar_entrada" value="1">
            <input
                type="hidden"
                name="cuenta_id"
                value="<?= (int) $cuenta['id'] ?>">

            <h2>⬆️ Registrar entrada</h2>

            <label for="entrada_tipo">Tipo</label>
            <select id="entrada_tipo" name="tipo">
                <option value="aporte">Aporte</option>
                <option value="excedente_mensual">
                    Excedente mensual
                </option>
                <option value="ajuste">Ajuste</option>
            </select>

            <label for="entrada_monto">Monto</label>
            <input
                id="entrada_monto"
                type="number"
                name="monto"
                min="1"
                required>

            <label for="entrada_fecha">Fecha</label>
            <input
                id="entrada_fecha"
                type="date"
                name="fecha"
                value="<?= e(date('Y-m-d')) ?>"
                required>

            <label for="entrada_concepto">Concepto</label>
            <input
                id="entrada_concepto"
                type="text"
                name="concepto"
                maxlength="150"
                required>

            <label for="entrada_observacion">Observación</label>
            <textarea
                id="entrada_observacion"
                name="observacion"
                rows="3"></textarea>

            <button class="btn" type="submit">
                Registrar entrada
            </button>
        </form>

        <form
            class="tesoreria-operation-card tesoreria-operation-card--salida"
            method="POST"
            action="/tesoreria.php">

            <input type="hidden" name="registrar_salida" value="1">
            <input
                type="hidden"
                name="cuenta_id"
                value="<?= (int) $cuenta['id'] ?>">

            <h2>⬇️ Registrar salida</h2>

            <label for="salida_tipo">Tipo</label>
            <select id="salida_tipo" name="tipo">
                <option value="retiro">Retiro</option>
                <option value="cobertura_deficit">
                    Cobertura de déficit
                </option>
                <option value="ajuste">Ajuste</option>
            </select>

            <label for="salida_monto">Monto</label>
            <input
                id="salida_monto"
                type="number"
                name="monto"
                min="1"
                required>

            <label for="salida_fecha">Fecha</label>
            <input
                id="salida_fecha"
                type="date"
                name="fecha"
                value="<?= e(date('Y-m-d')) ?>"
                required>

            <label for="salida_concepto">Concepto</label>
            <input
                id="salida_concepto"
                type="text"
                name="concepto"
                maxlength="150"
                required>

            <label for="salida_observacion">Observación</label>
            <textarea
                id="salida_observacion"
                name="observacion"
                rows="3"></textarea>

            <button class="btn-danger" type="submit">
                Registrar salida
            </button>
        </form>

    </section>

    <section class="tesoreria-panel">
        <header class="tesoreria-panel__header">
            <div>
                <h2>📋 Historial de movimientos</h2>
                <p>Movimientos del período seleccionado.</p>
            </div>

            <form
                class="tesoreria-periodo-form"
                method="GET"
                action="/tesoreria.php">

                <input
                    type="hidden"
                    name="cuenta"
                    value="<?= (int) $cuenta['id'] ?>">

                <input
                    type="month"
                    name="periodo"
                    value="<?= e($periodo) ?>">

                <button class="btn-secondary" type="submit">
                    Filtrar
                </button>
            </form>
        </header>

        <?php if (empty($movimientos)): ?>
            <div class="tesoreria-empty">
                <span>📭</span>
                <p>No existen movimientos para <?= e($periodo) ?>.</p>
            </div>
        <?php else: ?>
            <div class="tesoreria-table-wrapper">
                <table class="tesoreria-table">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Movimiento</th>
                            <th>Concepto</th>
                            <th>Referencia</th>
                            <th>Usuario</th>
                            <th>Monto</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($movimientos as $movimiento): ?>
                            <?php
                            $entrada =
                                $movimiento['naturaleza'] === 'entrada';
                            ?>

                            <tr>
                                <td>
                                    <?= e(date(
                                        'd-m-Y',
                                        strtotime($movimiento['fecha'])
                                    )) ?>
                                </td>

                                <td>
                                    <span class="tesoreria-chip <?= $entrada
                                        ? 'tesoreria-chip--entrada'
                                        : 'tesoreria-chip--salida' ?>">
                                        <?= $entrada ? 'Entrada' : 'Salida' ?>
                                    </span>

                                    <small>
                                        <?= e(ucfirst(str_replace(
                                            '_',
                                            ' ',
                                            $movimiento['tipo']
                                        ))) ?>
                                    </small>
                                </td>

                                <td>
                                    <strong>
                                        <?= e($movimiento['concepto']) ?>
                                    </strong>

                                    <?php if (!empty($movimiento['observacion'])): ?>
                                        <small>
                                            <?= e($movimiento['observacion']) ?>
                                        </small>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?php if (!empty($movimiento['referencia_modulo'])): ?>
                                        <?= e(ucfirst(
                                            $movimiento['referencia_modulo']
                                        )) ?>
                                        #<?= (int) $movimiento['referencia_id'] ?>
                                    <?php elseif (!empty($movimiento['transferencia_codigo'])): ?>
                                        <?= e($movimiento['transferencia_codigo']) ?>
                                    <?php else: ?>
                                        —
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?= e(
                                        $movimiento['usuario_nombre']
                                        ?? 'Sistema'
                                    ) ?>
                                </td>

                                <td>
                                    <strong class="<?= $entrada
                                        ? 'monto-entrada'
                                        : 'monto-salida' ?>">
                                        <?= $entrada ? '+' : '-' ?>
                                        $<?= number_format(
                                            (int) $movimiento['monto'],
                                            0,
                                            ',',
                                            '.'
                                        ) ?>
                                    </strong>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>
