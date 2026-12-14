<?php

$modo = $modo ?? 'web';
$esPdf = $modo === 'pdf';

$diasHorario = [
    'lunes' => 'Lunes',
    'martes' => 'Martes',
    'miercoles' => 'Miércoles',
    'jueves' => 'Jueves',
    'viernes' => 'Viernes',
    'sabado' => 'Sábado',
    'domingo' => 'Domingo'
];

$horasHorario = [];

for ($hora = 8; $hora <= 21; $hora++) {
    $horasHorario[] = str_pad((string) $hora, 2, '0', STR_PAD_LEFT) . ':00';
}

$clasesAgrupadas = [];

foreach ($clasesProfesor ?? [] as $clase) {
    $dia = strtolower(trim($clase['dia_semana'] ?? ''));
    $horaInicio = substr($clase['hora_inicio'] ?? '', 0, 5);

    if ($dia === '' || $horaInicio === '') {
        continue;
    }

    $clasesAgrupadas[$dia][$horaInicio][] = $clase;
}

$horasSemanales = (float) ($resumenProfesor['horas'] ?? 0);
$totalClases = (int) ($resumenProfesor['clases'] ?? 0);

if (!$esPdf) {
    require_once __DIR__ . '/../layouts/dashboard_header.php';
}
?>

<?php if (!$esPdf): ?>
    <link rel="stylesheet" href="/css/styles_horario_profesor.css">
<?php endif; ?>

<div class="horario-profesor-page <?= $esPdf ? 'horario-profesor-page--pdf' : '' ?>">

    <?php if (!$esPdf): ?>

        <section class="horario-selector no-print">
            <div>
                <h1>📅 Horario semanal del profesor</h1>
                <p>Selecciona un profesor para consultar e imprimir su horario.</p>
            </div>

            <form method="GET" action="clases.php">
                <input type="hidden" name="horario_profesor" value="1">

                <label for="profesor_id">Profesor</label>

                <select
                    id="profesor_id"
                    name="profesor_id"
                    onchange="this.form.submit()">

                    <option value="">Seleccione un profesor</option>

                    <?php foreach ($profesores as $profesorOpcion): ?>
                        <option
                            value="<?= (int) $profesorOpcion['id'] ?>"
                            <?= (int) $profesorId === (int) $profesorOpcion['id'] ? 'selected' : '' ?>>
                            <?= e($profesorOpcion['nombre']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </form>
        </section>

    <?php endif; ?>

    <?php if (!$profesor): ?>

        <?php if (!$esPdf): ?>
            <section class="horario-vacio">
                <div class="horario-vacio__icono">🧑‍🏫</div>
                <h2>Selecciona un profesor</h2>
                <p>El horario semanal aparecerá en esta sección.</p>
            </section>
        <?php endif; ?>

    <?php else: ?>

        <article class="horario-documento">

            <!-- <header class="horario-documento__encabezado">

                <div class="horario-logo">
                    <img
                        src="<?= $esPdf
                                    ? 'file://' . realpath(__DIR__ . '/../../../public/img/logo_cam.jpg')
                                    : '/img/logo_cam.jpg' ?>"
                        alt="Escuela CAM">
                </div>

                <div class="horario-titulo">
                    <h1>Escuela CAM</h1>
                    <h2>Horario semanal del profesor</h2>
                    <p>Centro de Aprendizaje Musical</p>
                </div>

                <div class="horario-encabezado__espacio" aria-hidden="true"></div>

            </header> -->

            <section class="profesor-ficha">

                <div class="profesor-datos">
                    <h3><?= e($profesor['nombre']) ?></h3>

                    <?php if (!empty($profesor['rut'])): ?>
                        <p><strong>RUT:</strong> <?= e($profesor['rut']) ?></p>
                    <?php endif; ?>

                    <?php if (!empty($profesor['telefono'])): ?>
                        <p><strong>Teléfono:</strong> <?= e($profesor['telefono']) ?></p>
                    <?php endif; ?>

                    <?php if (!empty($profesor['email'])): ?>
                        <p><strong>Correo:</strong> <?= e($profesor['email']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="profesor-especialidades">
                    <strong>Especialidades</strong>

                    <?php if (empty($especialidadesProfesor)): ?>
                        <p>Sin especialidades registradas.</p>
                    <?php else: ?>
                        <ul>
                            <?php foreach ($especialidadesProfesor as $especialidad): ?>
                                <li><?= e($especialidad['nombre']) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>

                <div class="profesor-resumen">
                    <div>
                        <span>Clases semanales</span>
                        <strong><?= $totalClases ?></strong>
                    </div>

                    <div>
                        <span>Horas semanales</span>
                        <strong><?= number_format($horasSemanales, 1, ',', '.') ?></strong>
                    </div>
                </div>

            </section>

            <?php if (!$esPdf): ?>

                <div class="horario-acciones no-print">
                    <a
                        class="btn-pdf"
                        href="clases.php?horario_profesor_pdf=1&profesor_id=<?= (int) $profesor['id'] ?>"
                        target="_blank"
                        rel="noopener noreferrer">
                        📄 Exportar PDF
                    </a>

                    <!-- <button
                        class="btn-secondary"
                        type="button"
                        onclick="window.print()">
                        🖨 Imprimir
                    </button> -->
                </div>

            <?php endif; ?>

            <section class="horario-tabla-contenedor">
                <table class="horario-tabla">
                    <thead>
                        <tr>
                            <th class="horario-columna-hora">Hora</th>
                            <?php foreach ($diasHorario as $nombreDia): ?>
                                <th><?= e($nombreDia) ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($horasHorario as $hora): ?>
                            <tr>
                                <th class="horario-columna-hora"><?= e($hora) ?></th>

                                <?php foreach ($diasHorario as $codigoDia => $nombreDia): ?>
                                    <td>
                                        <?php $clasesCelda = $clasesAgrupadas[$codigoDia][$hora] ?? []; ?>

                                        <?php foreach ($clasesCelda as $clase): ?>
                                            <div class="horario-clase">
                                                <strong><?= e($clase['especialidad'] ?? 'Clase') ?></strong>
                                                <span><?= e(ucfirst($clase['tipo'] ?? '')) ?></span>
                                                <span><?= e($clase['sala'] ?? '') ?></span>
                                                <small>
                                                    <?= e(substr($clase['hora_inicio'], 0, 5)) ?>
                                                    -
                                                    <?= e(substr($clase['hora_fin'], 0, 5)) ?>
                                                </small>
                                            </div>
                                        <?php endforeach; ?>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </section>

            <section class="horario-observaciones">
                <h3>Observaciones</h3>
                <div class="linea-observacion"></div>
                <div class="linea-observacion"></div>
                <div class="linea-observacion"></div>
            </section>

            <section class="horario-firmas">
                <div>
                    <span></span>
                    <p>Firma del profesor</p>
                </div>

                <div>
                    <span></span>
                    <p>Firma dirección</p>
                </div>
            </section>

            <footer class="horario-documento__footer">
                Emitido el <?= date('d-m-Y') ?>
            </footer>

        </article>

    <?php endif; ?>

</div>

<?php if (!$esPdf): ?>
    <?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>
<?php endif; ?>