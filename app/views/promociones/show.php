<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<link rel="stylesheet" href="/css/styles_promociones.css">

<div class="promo-page">

    <section class="promo-header">

        <div>
            <a class="promo-back" href="/promociones.php">
                ← Volver
            </a>

            <span class="promo-eyebrow">Promoción</span>
            <h1><?= e($promocion['nombre']) ?></h1>
            <p><?= e($promocion['descripcion'] ?? '') ?></p>
        </div>

        <a
            class="btn"
            href="/promociones.php?editar=<?= (int) $promocion['id'] ?>">
            Editar
        </a>

    </section>

    <?php if (getString('creada')): ?>
        <div class="promo-alert promo-alert--success">
            Promoción creada correctamente.
        </div>
    <?php endif; ?>

    <?php if (getString('actualizada')): ?>
        <div class="promo-alert promo-alert--success">
            Promoción actualizada correctamente.
        </div>
    <?php endif; ?>

    <section class="promo-detail-grid">

        <article class="promo-detail-main">

            <div class="promo-card__top">
                <span class="promo-status promo-status--<?= e($promocion['estado']) ?>">
                    <?= e(ucfirst($promocion['estado'])) ?>
                </span>

                <span class="promo-priority">
                    Prioridad <?= (int) $promocion['prioridad'] ?>
                </span>
            </div>

            <div class="promo-card__discount promo-card__discount--large">
                <strong>
                    <?= number_format(
                        (float) $promocion['porcentaje_descuento'],
                        0,
                        ',',
                        '.'
                    ) ?>%
                </strong>

                <span>
                    durante
                    <?= (int) $promocion['meses_duracion'] ?>
                    meses
                </span>
            </div>

            <dl class="promo-detail-list">
                <div>
                    <dt>Inicio contratación</dt>
                    <dd>
                        <?= !empty($promocion['fecha_inicio'])
                            ? e(date(
                                'd-m-Y',
                                strtotime($promocion['fecha_inicio'])
                            ))
                            : 'Sin fecha' ?>
                    </dd>
                </div>

                <div>
                    <dt>Término contratación</dt>
                    <dd>
                        <?= !empty($promocion['fecha_fin'])
                            ? e(date(
                                'd-m-Y',
                                strtotime($promocion['fecha_fin'])
                            ))
                            : 'Sin fecha' ?>
                    </dd>
                </div>

                <div>
                    <dt>Mostrar en web</dt>
                    <dd>
                        <?= (int) $promocion['mostrar_web'] === 1
                            ? 'Sí'
                            : 'No' ?>
                    </dd>
                </div>

                <div>
                    <dt>Registro activo</dt>
                    <dd>
                        <?= (int) $promocion['activo'] === 1
                            ? 'Sí'
                            : 'No' ?>
                    </dd>
                </div>
            </dl>

            <h2>Modalidades incluidas</h2>

            <div class="promo-selected-modalities">

                <?php foreach ($promocion['modalidades'] as $modalidad): ?>

                    <div>
                        <strong><?= e($modalidad['curso']) ?></strong>

                        <span>
                            <?= e(ucfirst($modalidad['tipo'])) ?>
                            ·
                            <?= (int) $modalidad['frecuencia'] ?>
                            clase(s) por semana
                        </span>
                    </div>

                <?php endforeach; ?>

            </div>

        </article>

        <aside class="promo-state-card">

            <h2>Cambiar estado</h2>

            <form method="POST" action="/promociones.php">

                <input
                    type="hidden"
                    name="cambiar_estado"
                    value="1">

                <input
                    type="hidden"
                    name="id"
                    value="<?= (int) $promocion['id'] ?>">

                <select name="estado">
                    <option value="borrador">Borrador</option>
                    <option value="programada">Programada</option>
                    <option value="activa">Activa</option>
                    <option value="finalizada">Finalizada</option>
                    <option value="cancelada">Cancelada</option>
                </select>

                <button class="btn" type="submit">
                    Actualizar estado
                </button>

            </form>

            <a
                class="btn-secondary"
                href="/promociones.php?duplicar=<?= (int) $promocion['id'] ?>">
                Duplicar promoción
            </a>

        </aside>

    </section>

    <section class="promo-panel">

        <header class="promo-panel__header">
            <div>
                <h2>👨‍🎓 Alumnos beneficiados</h2>
                <p>
                    Asignaciones realizadas a esta promoción.
                </p>
            </div>
        </header>

        <?php if (empty($alumnos)): ?>

            <div class="promo-empty">
                <span>👨‍🎓</span>
                <p>
                    Todavía no hay alumnos asociados.
                </p>
            </div>

        <?php else: ?>

            <div class="promo-table-wrapper">
                <table class="promo-table">
                    <thead>
                        <tr>
                            <th>Alumno</th>
                            <th>Curso</th>
                            <th>Descuento</th>
                            <th>Vigencia</th>
                            <th>Precio normal</th>
                            <th>Estado</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($alumnos as $alumno): ?>
                            <tr>
                                <td>
                                    <strong><?= e($alumno['alumno']) ?></strong>
                                    <small><?= e($alumno['rut']) ?></small>
                                </td>

                                <td>
                                    <?= e($alumno['curso'] ?? 'Sin curso') ?>
                                    <small>
                                        <?= e(ucfirst($alumno['tipo'] ?? '')) ?>
                                    </small>
                                </td>

                                <td>
                                    <?= number_format(
                                        (float) $alumno['porcentaje_descuento'],
                                        0,
                                        ',',
                                        '.'
                                    ) ?>%
                                </td>

                                <td>
                                    <?= e($alumno['periodo_inicio']) ?>
                                    a
                                    <?= e($alumno['periodo_fin']) ?>
                                </td>

                                <td>
                                    $<?= number_format(
                                        (int) $alumno['precio_normal'],
                                        0,
                                        ',',
                                        '.'
                                    ) ?>
                                </td>

                                <td>
                                    <?= (int) $alumno['activo'] === 1
                                        ? 'Activa'
                                        : 'Finalizada' ?>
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
