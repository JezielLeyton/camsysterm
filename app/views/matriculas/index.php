<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">

    <h1>🎓 Matrículas Pendientes</h1>
    <form
        method="POST"
        action="/matriculas.php"
        onsubmit="return confirm(
        '¿Generar las cuentas de matrícula para todos los alumnos pendientes?'
    );">

        <input
            type="hidden"
            name="generar_masivo"
            value="1">

        <button class="btn" type="submit">
            🎓 Generar matrículas masivamente
        </button>

    </form>

    <table border="1" cellpadding="10">

        <tr>
            <th>Alumno</th>
            <th>RUT</th>
            <th>Fecha inicio</th>
            <th>Acción</th>
        </tr>

        <?php while ($a = $alumnos->fetch(PDO::FETCH_ASSOC)): ?>

            <tr>

                <td><?= e($a['nombre']) ?></td>

                <td><?= e($a['rut']) ?></td>

                <td><?= e($a['fecha_inicio']) ?></td>

                <td>

                    <form method="POST" action="matriculas.php">

                        <input type="hidden" name="generar" value="1">

                        <input
                            type="hidden"
                            name="alumno_id"
                            value="<?= (int) $a['id'] ?>">

                        <button type="submit">
                            Generar matrícula
                        </button>

                    </form>

                </td>

            </tr>

        <?php endwhile; ?>

    </table>

    <br>

    <a class="btn" href="cuentas.php">
        ⬅ Ver cuentas
    </a>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>