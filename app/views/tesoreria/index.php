<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<link rel="stylesheet" href="/css/styles_tesoreria.css">

<div class="tesoreria-page">

    <section class="tesoreria-header">
        <div>
            <span class="tesoreria-eyebrow">Finanzas</span>
            <h1>🏦 Tesorería</h1>
            <p>Controla la caja operativa y los fondos de reserva.</p>
        </div>

        <a class="btn" href="/tesoreria.php?transferir=1">
            ⇄ Transferir entre fondos
        </a>
    </section>

    <?php if (!empty($error)): ?>
        <div class="tesoreria-alert tesoreria-alert--error">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <?php if (getString('transferencia_ok')): ?>
        <div class="tesoreria-alert tesoreria-alert--success">
            Transferencia realizada correctamente.
            Código:
            <strong><?= e(getString('transferencia_ok')) ?></strong>
        </div>
    <?php endif; ?>

    <section class="tesoreria-total">
        <div>
            <span>Saldo total en Tesorería</span>
            <strong>
                $<?= number_format((int) $saldoTotal, 0, ',', '.') ?>
            </strong>
        </div>
        <span class="tesoreria-total__icon">💰</span>
    </section>

    <section class="tesoreria-cuentas-grid">

        <?php foreach ($cuentas as $cuenta): ?>
            <?php
            $tipo = $cuenta['tipo'] ?? 'otro';
            $icono = match ($tipo) {
                'caja_operativa' => '💵',
                'contingencia' => '🛡️',
                'inversion' => '🎹',
                default => '🏦',
            };
            ?>

            <a
                class="tesoreria-cuenta-card tesoreria-cuenta-card--<?= e($tipo) ?>"
                href="/tesoreria.php?cuenta=<?= (int) $cuenta['id'] ?>">

                <div class="tesoreria-cuenta-card__top">
                    <span class="tesoreria-cuenta-card__icon">
                        <?= $icono ?>
                    </span>

                    <span class="tesoreria-cuenta-card__type">
                        <?= e(ucwords(str_replace('_', ' ', $tipo))) ?>
                    </span>
                </div>

                <h2><?= e($cuenta['nombre']) ?></h2>
                <p><?= e($cuenta['descripcion'] ?? '') ?></p>

                <div class="tesoreria-cuenta-card__saldo">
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

                <span class="tesoreria-cuenta-card__link">
                    Ver movimientos →
                </span>
            </a>
        <?php endforeach; ?>

    </section>

    <section class="tesoreria-panel">
        <header class="tesoreria-panel__header">
            <div>
                <h2>🧾 Últimos movimientos</h2>
                <p>Entradas, salidas y transferencias recientes.</p>
            </div>
        </header>

        <?php if (empty($ultimosMovimientos)): ?>
            <div class="tesoreria-empty">
                <span>📭</span>
                <p>No existen movimientos registrados.</p>
            </div>
        <?php else: ?>
            <div class="tesoreria-movimientos">
                <?php foreach ($ultimosMovimientos as $movimiento): ?>
                    <?php
                    $entrada =
                        $movimiento['naturaleza'] === 'entrada';
                    ?>

                    <article class="tesoreria-movimiento">
                        <div class="tesoreria-movimiento__icon <?= $entrada
                            ? 'tesoreria-movimiento__icon--entrada'
                            : 'tesoreria-movimiento__icon--salida' ?>">
                            <?= $entrada ? '⬆️' : '⬇️' ?>
                        </div>

                        <div class="tesoreria-movimiento__info">
                            <strong><?= e($movimiento['concepto']) ?></strong>
                            <span>
                                <?= e($movimiento['cuenta_nombre']) ?>
                                ·
                                <?= e(ucfirst(str_replace(
                                    '_',
                                    ' ',
                                    $movimiento['tipo']
                                ))) ?>
                            </span>
                        </div>

                        <div class="tesoreria-movimiento__monto">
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

                            <small>
                                <?= e(date(
                                    'd-m-Y',
                                    strtotime($movimiento['fecha'])
                                )) ?>
                            </small>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>
