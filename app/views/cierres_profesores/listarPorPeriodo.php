<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">

    <h1>📅 Cierres Mensuales de Remuneraciones</h1>

    <form method="GET">

        <label>Periodo</label>

        <input
            type="month"
            name="periodo"
            value="<?= e($periodo) ?>">

        <button class="btn">
            Ver período
        </button>

    </form>

    <br>

    <form method="POST">

        <input type="hidden" name="generar" value="1">

        <input
            type="hidden"
            name="periodo"
            value="<?= e($periodo) ?>">

        <button class="btn">
            ⚡ Generar cierres mensuales
        </button>

    </form>

    <hr>

    <h2>📊 Resumen del período</h2>

    <table border="1" cellpadding="10">

        <tr>
            <th>Total cierres</th>
            <th>Pagados</th>
            <th>Pendientes</th>
            <th>Total remuneraciones</th>
            <th>Total pagado</th>
            <th>Total pendiente</th>
        </tr>

        <tr>
            <td><?= (int)$resumenMensual['total_cierres'] ?></td>

            <td>
                🟢 <?= (int)$resumenMensual['pagados'] ?>
            </td>

            <td>
                🟡 <?= (int)$resumenMensual['pendientes'] ?>
            </td>

            <td>
                <strong>
                    $<?= number_format($resumenMensual['total_remuneraciones'], 0, ',', '.') ?>
                </strong>
            </td>

            <td>
                $<?= number_format($resumenMensual['total_pagado'], 0, ',', '.') ?>
            </td>

            <td>
                $<?= number_format($resumenMensual['total_pendiente'], 0, ',', '.') ?>
            </td>
        </tr>

    </table>

    <br>

    <table border="1" cellpadding="10">

        <tr>
            <th>Total clases</th>
            <th>Total contratos</th>
            <th>Total boletas</th>
            <th>Total retenciones</th>
        </tr>

        <tr>
            <td>
                $<?= number_format($resumenMensual['total_clases'], 0, ',', '.') ?>
            </td>

            <td>
                $<?= number_format($resumenMensual['total_contratos'], 0, ',', '.') ?>
            </td>

            <td>
                $<?= number_format($resumenMensual['total_boletas'], 0, ',', '.') ?>
            </td>

            <td>
                $<?= number_format($resumenMensual['total_retenciones'], 0, ',', '.') ?>
            </td>

        </tr>

    </table>

    <hr>

    <h2>📋 Detalle de cierres</h2>

    <table>

        <tr>

            <th>Código</th>

            <th>Trabajador</th>

            <th>Monto clases</th>

            <th>Líquido contrato</th>

            <th>Boleta</th>

            <th>Retención</th>

            <th>Total depósito</th>

            <th>Estado</th>

            <th>Acciones</th>

        </tr>

        <?php while ($c = $cierres->fetch(PDO::FETCH_ASSOC)): ?>

            <tr>

                <td><?= e($c['codigo']) ?></td>

                <td><?= e($c['trabajador']) ?></td>

                <td>
                    $<?= number_format($c['monto_clases'], 0, ',', '.') ?>
                </td>

                <td>
                    $<?= number_format($c['liquido_contrato'], 0, ',', '.') ?>
                </td>

                <td>
                    $<?= number_format($c['monto_boleta'], 0, ',', '.') ?>
                </td>

                <td>
                    $<?= number_format($c['retencion_monto'], 0, ',', '.') ?>
                </td>

                <td>
                    <strong>
                        $<?= number_format($c['total_deposito'], 0, ',', '.') ?>
                    </strong>
                </td>

                <td>

                    <?php if ($c['estado_pago'] === 'pagado'): ?>

                        🟢 Pagado

                        <?php if (!empty($c['gasto_id'])): ?>

                            <br>
                            <small>
                                Gasto ID <?= (int)$c['gasto_id'] ?>
                            </small>

                        <?php endif; ?>

                    <?php else: ?>

                        🟡 Pendiente

                    <?php endif; ?>

                </td>

                <td>

                    <a class="btn-secondary"
                        href="cierre_profesor.php?id=<?= (int)$c['id'] ?>">
                        Abrir
                    </a>

                </td>

            </tr>

        <?php endwhile; ?>

    </table>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>