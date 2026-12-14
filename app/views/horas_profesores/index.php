<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">

    <h1>👨‍🏫 Resumen mensual profesores</h1>

    <form method="GET" action="horas_profesores.php">
        <label>Periodo</label>
        <input type="month" name="periodo" value="<?= e($periodo) ?>">
        <button class="btn" type="submit">Ver</button>
    </form>
    <br>
    <form method="POST" action="horas_profesores.php">

        <input type="hidden" name="generar_periodo" value="1">
        <input type="hidden" name="periodo" value="<?= e($periodo) ?>">

        <button class="btn" type="submit">
            ⚡ Generar período
        </button>

    </form>


    <br>

    <table border="1" cellpadding="10">
        <tr>
            <th>Profesor</th>
            <th>Monto programado</th>
            <th>Monto a pagar</th>
            <th>Ajustes</th>
            <th>Acciones</th>
        </tr>

        <?php while ($r = $resumen->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <td><?= e($r['profesor']) ?></td>
                <td>$<?= number_format((int) $r['monto_programado'], 0, ',', '.') ?></td>
                <td>$<?= number_format((int) $r['monto_pagado'], 0, ',', '.') ?></td>
                <td>
                    <?= (int) $r['monto_programado'] !== (int) $r['monto_pagado'] ? '⚠️ Sí' : '-' ?>
                </td>
                <td>
                    <a class="btn-secondary"
                        href="horas_profesores.php?detalle=<?= (int) $r['profesor_id'] ?>&periodo=<?= e($periodo) ?>">
                        Ver detalle
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>