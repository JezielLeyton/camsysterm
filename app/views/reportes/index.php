<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">
    <h1>📊 Reporte Financiero</h1>

    <form method="GET" action="reportes.php">
        <label>Mes</label>
        <input type="month" name="mes" value="<?= e($mes) ?>">
        <button type="submit">Ver reporte</button>
    </form>

    <br>

    <table border="1" cellpadding="10">
        <tr>
            <th>Ingresos</th>
            <th>Gastos</th>
            <th>Saldo</th>
        </tr>
        <tr>
            <td>$<?= number_format((int) $ingresos, 0, ',', '.') ?></td>
            <td>$<?= number_format((int) $gastos, 0, ',', '.') ?></td>
            <td><strong>$<?= number_format((int) $saldo, 0, ',', '.') ?></strong></td>
        </tr>
    </table>

    <hr>

    <h2>💵 Ingresos por método</h2>

    <table border="1" cellpadding="10">
        <tr>
            <th>Método</th>
            <th>Total</th>
        </tr>

        <?php if (empty($ingresosMetodo)): ?>
            <tr>
                <td colspan="2">Sin ingresos en este mes</td>
            </tr>
        <?php else: ?>
            <?php foreach ($ingresosMetodo as $i): ?>
                <tr>
                    <td><?= e(ucfirst($i['metodo'])) ?></td>
                    <td>$<?= number_format((int) $i['total'], 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>

    <hr>

    <h2>🧾 Gastos por categoría</h2>

    <table border="1" cellpadding="10">
        <tr>
            <th>Categoría</th>
            <th>Total</th>
        </tr>

        <?php if (empty($gastosCategoria)): ?>
            <tr>
                <td colspan="2">Sin gastos en este mes</td>
            </tr>
        <?php else: ?>
            <?php foreach ($gastosCategoria as $g): ?>
                <tr>
                    <td>
                        <span style="color: <?= e($g['color']) ?>;">
                            <?= e($g['icono']) ?> <?= e($g['nombre']) ?>
                        </span>
                    </td>
                    <td>$<?= number_format((int) $g['total'], 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>

    <hr>

    <h2>Últimos pagos</h2>

    <table border="1" cellpadding="10">
        <tr>
            <th>Fecha</th>
            <th>Alumno</th>
            <th>Concepto</th>
            <th>Monto</th>
            <th>Método</th>
        </tr>

        <?php if (empty($ultimosPagos)): ?>
            <tr>
                <td colspan="5">Sin pagos registrados</td>
            </tr>
        <?php else: ?>
            <?php foreach ($ultimosPagos as $p): ?>
                <tr>
                    <td><?= e($p['fecha']) ?></td>
                    <td><?= e($p['alumno']) ?></td>
                    <td><?= e(ucfirst($p['concepto'])) ?> <?= e($p['periodo']) ?></td>
                    <td>$<?= number_format((int) $p['monto'], 0, ',', '.') ?></td>
                    <td><?= e(ucfirst($p['metodo'])) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>

    <hr>

    <h2>Últimos gastos</h2>

    <table border="1" cellpadding="10">
        <tr>
            <th>Fecha</th>
            <th>Categoría</th>
            <th>Concepto</th>
            <th>Monto</th>
            <th>Método</th>
        </tr>

        <?php if (empty($ultimosGastos)): ?>
            <tr>
                <td colspan="5">Sin gastos registrados</td>
            </tr>
        <?php else: ?>
            <?php foreach ($ultimosGastos as $g): ?>
                <tr>
                    <td><?= e($g['fecha']) ?></td>
                    <td><?= e($g['icono']) ?> <?= e($g['categoria']) ?></td>
                    <td><?= e($g['concepto']) ?></td>
                    <td>$<?= number_format((int) $g['monto'], 0, ',', '.') ?></td>
                    <td><?= e(ucfirst($g['metodo'])) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>
</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>