<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<link rel="stylesheet" href="/css/styles_cierres_mensuales.css">

<div class="cierre-page">

    <section class="cierre-header">

        <div>
            <span class="cierre-eyebrow">Contabilidad</span>

            <h1>📊 Cierre mensual</h1>

            <p>
                Calcula, revisa y registra la fotografía financiera de cada período.
            </p>
        </div>

        <a
            class="btn-secondary"
            href="/cierres_mensuales.php?historial=1">
            🕘 Ver historial
        </a>

    </section>

    <?php if (!empty($error)): ?>

        <div class="cierre-alert cierre-alert--error">
            <?= e($error) ?>
        </div>

    <?php endif; ?>

    <section class="cierre-selector-card">

        <div>
            <h2>Seleccionar período</h2>

            <p>
                El cálculo no guarda información hasta que generes el borrador.
            </p>
        </div>

        <form
            class="cierre-selector-form"
            method="POST"
            action="/cierres_mensuales.php">

            <input
                type="hidden"
                name="calcular"
                value="1">

            <label for="periodo">Período</label>

            <input
                id="periodo"
                type="month"
                name="periodo"
                value="<?= e(date('Y-m')) ?>"
                required>

            <button class="btn" type="submit">
                Calcular cierre
            </button>

        </form>

    </section>

    <section class="cierre-panel">

        <header class="cierre-panel__header">

            <div>
                <h2>📚 Cierres recientes</h2>

                <p>
                    Últimos borradores y períodos cerrados.
                </p>
            </div>

        </header>

        <?php if (empty($cierres)): ?>

            <div class="cierre-empty">
                <span>📭</span>

                <p>
                    Aún no existen cierres mensuales registrados.
                </p>
            </div>

        <?php else: ?>

            <div class="cierre-history-grid">

                <?php foreach ($cierres as $cierre): ?>

                    <?php
                    $resultado = (int) $cierre['resultado'];
                    $cerrado = $cierre['estado'] === 'cerrado';
                    ?>

                    <a
                        class="cierre-history-card"
                        href="/cierres_mensuales.php?ver=<?= (int) $cierre['id'] ?>">

                        <div class="cierre-history-card__top">

                            <strong>
                                <?= e($cierre['periodo']) ?>
                            </strong>

                            <span class="cierre-status <?= $cerrado
                                ? 'cierre-status--cerrado'
                                : 'cierre-status--borrador' ?>">

                                <?= $cerrado
                                    ? 'Cerrado'
                                    : 'Borrador' ?>

                            </span>

                        </div>

                        <div class="cierre-history-card__result <?= $resultado >= 0
                            ? 'resultado-positivo'
                            : 'resultado-negativo' ?>">

                            <?= $resultado >= 0 ? '+' : '-' ?>

                            $<?= number_format(
                                abs($resultado),
                                0,
                                ',',
                                '.'
                            ) ?>

                        </div>

                        <small>
                            Ingresos:
                            $<?= number_format(
                                (int) $cierre['ingresos'],
                                0,
                                ',',
                                '.'
                            ) ?>

                            · Gastos:
                            $<?= number_format(
                                (int) $cierre['gastos'],
                                0,
                                ',',
                                '.'
                            ) ?>
                        </small>

                    </a>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </section>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>
