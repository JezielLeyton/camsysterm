<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">
    <h1>🧾 Gastos</h1>

    <a class="btn" href="gastos.php?crear=1">➕ Nuevo gasto</a>

    <br><br>

    <h3>📊 Resumen</h3>

    <table border="1" cellpadding="10">
        <tr>
            <th>Gastos hoy</th>
            <th>Gastos del mes</th>
            <th>Cantidad del mes</th>
        </tr>
        <tr>
            <td>$<?= number_format((int) $resumen['total_hoy'], 0, ',', '.') ?></td>
            <td>$<?= number_format((int) $resumen['total_mes'], 0, ',', '.') ?></td>
            <td><?= (int) $resumen['cantidad_mes'] ?></td>
        </tr>
    </table>

    <hr>

    <h3>🔎 Filtros</h3>

    <div class="filtros">
        <form method="GET" action="gastos.php">

            <label>Mes</label>
            <input type="month" name="mes" value="<?= e($_GET['mes'] ?? date('Y-m')) ?>">

            <label>Categoría</label>
            <select name="categoria_id">
                <option value="">Todas</option>

                <?php foreach ($categorias as $cat): ?>
                    <option value="<?= (int) $cat['id'] ?>"
                        <?= (($_GET['categoria_id'] ?? '') == $cat['id']) ? 'selected' : '' ?>>
                        <?= e($cat['icono']) ?> <?= e($cat['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Método</label>
            <select name="metodo">
                <option value="">Todos</option>

                <?php
                $metodos = ['efectivo', 'transferencia', 'debito', 'credito', 'cheque'];
                foreach ($metodos as $m):
                ?>
                    <option value="<?= e($m) ?>"
                        <?= (($_GET['metodo'] ?? '') === $m) ? 'selected' : '' ?>>
                        <?= e(ucfirst($m)) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button class="btn" type="submit">Filtrar</button>
            <a class="btn-secondary" href="gastos.php">🔄 Limpiar</a>

        </form>
    </div>

    <br>

    <table border="1" cellpadding="10">
        <tr>
            <th>Fecha</th>
            <th>Categoría</th>
            <th>Concepto</th>
            <th>Método</th>
            <th>Monto</th>
            <th>Observación</th>
            <th>Acciones</th>
        </tr>

        <?php $hayGastos = false; ?>

        <?php while ($g = $gastos->fetch(PDO::FETCH_ASSOC)): ?>
            <?php $hayGastos = true; ?>

            <tr>
                <td><?= e($g['fecha']) ?></td>

                <td>
                    <span style="color: <?= e($g['color']) ?>;">
                        <?= e($g['icono']) ?> <?= e($g['categoria']) ?>
                    </span>
                </td>

                <td><?= e($g['concepto']) ?></td>

                <td><?= e(ucfirst($g['metodo'])) ?></td>

                <td>$<?= number_format((int) $g['monto'], 0, ',', '.') ?></td>

                <td><?= e($g['observacion'] ?: '-') ?></td>

                <td>
                    <a class="btn-secondary" href="gastos.php?editar=<?= (int) $g['id'] ?>">
                        Editar
                    </a>

                    <?php if (!empty($g['cierre_id'])): ?>
                        |
                        <a class="btn-secondary"
                            href="cierre_profesor.php?id=<?= (int) $g['cierre_id'] ?>">
                            Ver expediente <?= e($g['cierre_codigo']) ?>
                        </a>
                    <?php endif; ?>

                    |
                    <a class="btn-danger"
                        href="gastos.php?eliminar=<?= (int) $g['id'] ?>"
                        onclick="return confirm('¿Eliminar este gasto?')">
                        Eliminar
                    </a>
                </td>
            </tr>

        <?php endwhile; ?>

        <?php if (!$hayGastos): ?>
            <tr>
                <td colspan="7">No hay gastos registrados para este filtro.</td>
            </tr>
        <?php endif; ?>

    </table>
</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>