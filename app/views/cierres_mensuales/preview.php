<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<link rel="stylesheet" href="/css/styles_cierres_mensuales.css">

<div class="cierre-page">

    <section class="cierre-header">

        <div>
            <a
                class="cierre-back"
                href="/cierres_mensuales.php">
                ← Volver
            </a>

            <span class="cierre-eyebrow">
                Vista previa
            </span>

            <h1>
                Cierre <?= e($resumen['periodo']) ?>
            </h1>

            <p>
                Revisa los datos antes de generar el borrador.
            </p>
        </div>

    </section>

    <?php if (!empty($error)): ?>

        <div class="cierre-alert cierre-alert--error">
            <?= e($error) ?>
        </div>

    <?php endif; ?>

    <section class="cierre-financial-grid">

        <article class="cierre-kpi cierre-kpi--ingreso">
            <span>Ingresos</span>

            <strong>
                $<?= number_format(
                    (int) $resumen['ingresos'],
                    0,
                    ',',
                    '.'
                ) ?>
            </strong>

            <small>
                <?= (int) $resumen['pagos_registrados'] ?>
                pagos registrados
            </small>
        </article>

        <article class="cierre-kpi cierre-kpi--gasto">
            <span>Gastos</span>

            <strong>
                $<?= number_format(
                    (int) $resumen['gastos'],
                    0,
                    ',',
                    '.'
                ) ?>
            </strong>

            <small>
                <?= (int) $resumen['gastos_registrados'] ?>
                gastos registrados
            </small>
        </article>

        <?php
        $resultado = (int) $resumen['resultado'];
        ?>

        <article class="cierre-kpi <?= $resultado >= 0
            ? 'cierre-kpi--resultado-positivo'
            : 'cierre-kpi--resultado-negativo' ?>">

            <span>Resultado</span>

            <strong>
                <?= $resultado >= 0 ? '+' : '-' ?>

                $<?= number_format(
                    abs($resultado),
                    0,
                    ',',
                    '.'
                ) ?>
            </strong>

            <small>
                <?= $resultado > 0
                    ? 'Excedente del período'
                    : ($resultado < 0
                        ? 'Déficit del período'
                        : 'Período equilibrado') ?>
            </small>
        </article>

    </section>

    <section class="cierre-section">

        <header class="cierre-section__header">
            <h2>🏦 Fotografía de Tesorería</h2>
        </header>

        <div class="cierre-snapshot-grid">

            <article>
                <span>Caja operativa</span>

                <strong>
                    $<?= number_format(
                        (int) $resumen['saldo_caja_operativa'],
                        0,
                        ',',
                        '.'
                    ) ?>
                </strong>
            </article>

            <article>
                <span>Fondo de contingencia</span>

                <strong>
                    $<?= number_format(
                        (int) $resumen['saldo_contingencia'],
                        0,
                        ',',
                        '.'
                    ) ?>
                </strong>
            </article>

            <article>
                <span>Fondo de inversión</span>

                <strong>
                    $<?= number_format(
                        (int) $resumen['saldo_inversion'],
                        0,
                        ',',
                        '.'
                    ) ?>
                </strong>
            </article>

            <article>
                <span>Total Tesorería</span>

                <strong>
                    $<?= number_format(
                        (int) $resumen['saldo_tesoreria_total'],
                        0,
                        ',',
                        '.'
                    ) ?>
                </strong>
            </article>

        </div>

    </section>

    <section class="cierre-section">

        <header class="cierre-section__header">
            <h2>📌 Indicadores del período</h2>
        </header>

        <div class="cierre-indicators-grid">

            <article>
                <strong>
                    <?= (int) $resumen['alumnos_registrados'] ?>
                </strong>

                <span>Alumnos registrados</span>
            </article>

            <article>
                <strong>
                    <?= (int) $resumen['alumnos_matricula_pendiente'] ?>
                </strong>

                <span>Matrículas pendientes</span>
            </article>

            <article>
                <strong>
                    <?= (int) $resumen['clases_programadas'] ?>
                </strong>

                <span>Clases programadas</span>
            </article>

            <article>
                <strong>
                    <?= (int) $resumen['cuentas_vencidas'] ?>
                </strong>

                <span>Cuentas vencidas</span>
            </article>

        </div>

    </section>

    <section class="cierre-section">

        <header class="cierre-section__header">
            <h2>🧾 Resumen de operaciones</h2>
        </header>

        <div class="cierre-detail-columns">

            <div>
                <h3>Ingresos</h3>

                <?php if (empty($resumen['detalle_ingresos'])): ?>

                    <p>No existen pagos en el período.</p>

                <?php else: ?>

                    <?php foreach (
                        array_slice(
                            $resumen['detalle_ingresos'],
                            0,
                            8
                        ) as $pago
                    ): ?>

                        <div class="cierre-detail-item">
                            <span>
                                <?= e($pago['alumno']) ?>
                                ·
                                <?= e(ucfirst($pago['concepto'])) ?>
                            </span>

                            <strong class="resultado-positivo">
                                +$<?= number_format(
                                    (int) $pago['monto'],
                                    0,
                                    ',',
                                    '.'
                                ) ?>
                            </strong>
                        </div>

                    <?php endforeach; ?>

                <?php endif; ?>
            </div>

            <div>
                <h3>Gastos</h3>

                <?php if (empty($resumen['detalle_gastos'])): ?>

                    <p>No existen gastos en el período.</p>

                <?php else: ?>

                    <?php foreach (
                        array_slice(
                            $resumen['detalle_gastos'],
                            0,
                            8
                        ) as $gasto
                    ): ?>

                        <div class="cierre-detail-item">
                            <span>
                                <?= e($gasto['concepto']) ?>
                                ·
                                <?= e($gasto['categoria']) ?>
                            </span>

                            <strong class="resultado-negativo">
                                -$<?= number_format(
                                    (int) $gasto['monto'],
                                    0,
                                    ',',
                                    '.'
                                ) ?>
                            </strong>
                        </div>

                    <?php endforeach; ?>

                <?php endif; ?>
            </div>

        </div>

    </section>

    <form
        class="cierre-generate-form"
        method="POST"
        action="/cierres_mensuales.php">

        <input
            type="hidden"
            name="guardar_borrador"
            value="1">

        <input
            type="hidden"
            name="periodo"
            value="<?= e($resumen['periodo']) ?>">

        <label for="observacion">
            Observación del borrador
        </label>

        <textarea
            id="observacion"
            name="observacion"
            rows="3"
            placeholder="Información adicional para este cierre"></textarea>

        <div class="cierre-actions">

            <button class="btn" type="submit">
                Generar borrador
            </button>

            <a
                class="btn-secondary"
                href="/cierres_mensuales.php">
                Cancelar
            </a>

        </div>

    </form>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>
