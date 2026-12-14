<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">
    <h1>💰 Cuentas (Mensualidades)</h1>

    <br>

    <form method="POST" action="cuentas.php">
        <input type="hidden" name="generar_masivo" value="1">
        <button type="submit">⚡ Generar cuentas masivas</button>
    </form>

    <hr>

    <h3>🔎 Filtros</h3>

    <div class="filtros">
        <form method="GET" action="cuentas.php">

            <select name="alumno_id">
                <option value="">Todos los alumnos</option>

                <?php foreach ($alumnos as $a): ?>
                    <option value="<?= (int) $a['id'] ?>"
                        <?= (($_GET['alumno_id'] ?? '') == $a['id']) ? 'selected' : '' ?>>
                        <?= e($a['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="estado">
                <option value="">Todos</option>
                <option value="pendiente" <?= ($_GET['estado'] ?? '') === 'pendiente' ? 'selected' : '' ?>>
                    Pendientes
                </option>
                <option value="parcial" <?= ($_GET['estado'] ?? '') === 'parcial' ? 'selected' : '' ?>>
                    Parciales
                </option>
                <option value="pagado" <?= ($_GET['estado'] ?? '') === 'pagado' ? 'selected' : '' ?>>
                    Pagados
                </option>
            </select>

            <button class="btn" type="submit">Filtrar</button>
            <a class="btn-secondary" href="cuentas.php">🔄 Limpiar</a>

        </form>
    </div>

    <br>

    <table border="1" cellpadding="10">
        <tr>
            <th>Alumno</th>
            <th>Periodo</th>
            <th>Concepto</th>
            <th>Total</th>
            <th>Pagado</th>
            <th>Saldo</th>
            <th>Estado</th>
            <th>Pago</th>
        </tr>

        <?php while ($c = $cuentas->fetch(PDO::FETCH_ASSOC)): ?>
            <?php $saldo = (int) $c['monto_total'] - (int) $c['monto_pagado']; ?>

            <tr>
                <td><?= e($c['alumno']) ?></td>
                <td><?= e($c['periodo']) ?></td>
                <td><?= e(ucfirst($c['concepto'])) ?></td>
                <td>$<?= number_format((int) $c['monto_total'], 0, ',', '.') ?></td>
                <td>$<?= number_format((int) $c['monto_pagado'], 0, ',', '.') ?></td>
                <td>$<?= number_format($saldo, 0, ',', '.') ?></td>
                <td><?= e($c['estado']) ?></td>

                <td>
                    <?php if ($c['estado'] !== 'pagado' && $saldo > 0): ?>

                        <a class="btn" href="cuentas.php?pagar=<?= (int) $c['id'] ?>">
                            💵 Pagar
                        </a>

                        <a class="btn-ajustar" href="cuentas.php?ajustar=<?= (int) $c['id'] ?>">
                            ✏️ Ajustar
                        </a>

                    <?php else: ?>

                        ✅ Pagado

                    <?php endif; ?>

                    <a class="btn-secondary" href="cuentas.php?ver=<?= (int) $c['id'] ?>">
                        👁 Ver
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>

    <br>

    <div style="margin-top:20px; display:flex; gap:15px; align-items:center;">

        <?php if ((int) $pagina > 1): ?>

            <a class="btn-secondary"
                href="cuentas.php?pagina=<?= (int) $pagina - 1 ?>&alumno_id=<?= e($_GET['alumno_id'] ?? '') ?>&estado=<?= e($_GET['estado'] ?? '') ?>">
                ⬅ Anterior
            </a>

        <?php endif; ?>

        <span>
            Página <?= (int) $pagina ?> de <?= (int) $totalPaginas ?>
        </span>

        <?php if ((int) $pagina < (int) $totalPaginas): ?>

            <a class="btn"
                href="cuentas.php?pagina=<?= (int) $pagina + 1 ?>&alumno_id=<?= e($_GET['alumno_id'] ?? '') ?>&estado=<?= e($_GET['estado'] ?? '') ?>">
                Siguiente ➡
            </a>

        <?php endif; ?>

    </div>
</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>