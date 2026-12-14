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
                Contabilidad
            </span>

            <h1>🕘 Historial de cierres</h1>

            <p>
                Consulta todos los períodos registrados.
            </p>
        </div>

    </section>

    <section class="cierre-panel">

        <?php if (empty($cierres)): ?>

            <div class="cierre-empty">
                <span>📭</span>
                <p>No existen cierres mensuales.</p>
            </div>

        <?php else: ?>

            <div class="cierre-table-wrapper">

                <table class="cierre-table">

                    <thead>
                        <tr>
                            <th>Período</th>
                            <th>Ingresos</th>
                            <th>Gastos</th>
                            <th>Resultado</th>
                            <th>Acción</th>
                            <th>Estado</th>
                            <th></th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($cierres as $cierre): ?>

                            <?php
                            $resultado = (int) $cierre['resultado'];
                            ?>

                            <tr>
                                <td>
                                    <strong>
                                        <?= e($cierre['periodo']) ?>
                                    </strong>
                                </td>

                                <td>
                                    $<?= number_format(
                                        (int) $cierre['ingresos'],
                                        0,
                                        ',',
                                        '.'
                                    ) ?>
                                </td>

                                <td>
                                    $<?= number_format(
                                        (int) $cierre['gastos'],
                                        0,
                                        ',',
                                        '.'
                                    ) ?>
                                </td>

                                <td>
                                    <strong class="<?= $resultado >= 0
                                        ? 'resultado-positivo'
                                        : 'resultado-negativo' ?>">

                                        <?= $resultado >= 0 ? '+' : '-' ?>

                                        $<?= number_format(
                                            abs($resultado),
                                            0,
                                            ',',
                                            '.'
                                        ) ?>
                                    </strong>
                                </td>

                                <td>
                                    <?= e(ucwords(str_replace(
                                        '_',
                                        ' ',
                                        $cierre['accion_resultado']
                                    ))) ?>
                                </td>

                                <td>
                                    <span class="cierre-status <?= $cierre['estado'] === 'cerrado'
                                        ? 'cierre-status--cerrado'
                                        : 'cierre-status--borrador' ?>">

                                        <?= e(ucfirst($cierre['estado'])) ?>
                                    </span>
                                </td>

                                <td>
                                    <a
                                        class="btn-secondary"
                                        href="/cierres_mensuales.php?ver=<?= (int) $cierre['id'] ?>">

                                        Ver
                                    </a>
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
