<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<link rel="stylesheet" href="/css/styles_promociones.css">

<div class="promo-page">

    <section class="promo-header">

        <div>
            <span class="promo-eyebrow">Comercial</span>
            <h1>🎁 Centro de promociones</h1>

            <p>
                Administra campañas, descuentos y modalidades participantes.
            </p>
        </div>

        <a
            class="btn"
            href="/promociones.php?crear=1">
            + Nueva promoción
        </a>

    </section>

    <?php if (!empty($error)): ?>
        <div class="promo-alert promo-alert--error">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <section class="promo-stats">

        <article>
            <span>Activas</span>
            <strong><?= (int) $resumen['activas'] ?></strong>
        </article>

        <article>
            <span>Programadas</span>
            <strong><?= (int) $resumen['programadas'] ?></strong>
        </article>

        <article>
            <span>Borradores</span>
            <strong><?= (int) $resumen['borradores'] ?></strong>
        </article>

        <article>
            <span>Alumnos beneficiados</span>
            <strong><?= (int) $resumen['beneficiados'] ?></strong>
        </article>

    </section>

    <section class="promo-panel">

        <form
            class="promo-filter"
            method="GET"
            action="/promociones.php">

            <label for="estado">Filtrar estado</label>

            <select id="estado" name="estado">
                <option value="">Todos</option>
                <option value="activa" <?= $estadoFiltro === 'activa' ? 'selected' : '' ?>>
                    Activas
                </option>
                <option value="programada" <?= $estadoFiltro === 'programada' ? 'selected' : '' ?>>
                    Programadas
                </option>
                <option value="borrador" <?= $estadoFiltro === 'borrador' ? 'selected' : '' ?>>
                    Borradores
                </option>
                <option value="finalizada" <?= $estadoFiltro === 'finalizada' ? 'selected' : '' ?>>
                    Finalizadas
                </option>
                <option value="cancelada" <?= $estadoFiltro === 'cancelada' ? 'selected' : '' ?>>
                    Canceladas
                </option>
            </select>

            <button class="btn-secondary" type="submit">
                Filtrar
            </button>
        </form>

        <?php if (empty($promociones)): ?>

            <div class="promo-empty">
                <span>🎁</span>
                <p>No existen promociones para mostrar.</p>
            </div>

        <?php else: ?>

            <div class="promo-grid">

                <?php foreach ($promociones as $promocion): ?>

                    <article class="promo-card">

                        <div class="promo-card__top">

                            <span class="promo-status promo-status--<?= e($promocion['estado']) ?>">
                                <?= e(ucfirst($promocion['estado'])) ?>
                            </span>

                            <span class="promo-priority">
                                Prioridad <?= (int) $promocion['prioridad'] ?>
                            </span>

                        </div>

                        <h2><?= e($promocion['nombre']) ?></h2>

                        <p><?= e($promocion['descripcion'] ?? '') ?></p>

                        <div class="promo-card__discount">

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

                        <dl>
                            <div>
                                <dt>Modalidades</dt>
                                <dd><?= (int) $promocion['modalidades_total'] ?></dd>
                            </div>

                            <div>
                                <dt>Alumnos</dt>
                                <dd><?= (int) $promocion['alumnos_total'] ?></dd>
                            </div>

                            <div>
                                <dt>Mostrar web</dt>
                                <dd>
                                    <?= (int) $promocion['mostrar_web'] === 1
                                        ? 'Sí'
                                        : 'No' ?>
                                </dd>
                            </div>
                        </dl>

                        <div class="promo-card__dates">

                            <span>
                                Desde:
                                <?= !empty($promocion['fecha_inicio'])
                                    ? e(date(
                                        'd-m-Y',
                                        strtotime($promocion['fecha_inicio'])
                                    ))
                                    : 'Sin fecha' ?>
                            </span>

                            <span>
                                Hasta:
                                <?= !empty($promocion['fecha_fin'])
                                    ? e(date(
                                        'd-m-Y',
                                        strtotime($promocion['fecha_fin'])
                                    ))
                                    : 'Sin fecha' ?>
                            </span>

                        </div>

                        <div class="promo-card__actions">

                            <a
                                class="btn-secondary"
                                href="/promociones.php?ver=<?= (int) $promocion['id'] ?>">
                                Ver
                            </a>

                            <a
                                class="btn"
                                href="/promociones.php?editar=<?= (int) $promocion['id'] ?>">
                                Editar
                            </a>

                            <a
                                class="btn-secondary"
                                href="/promociones.php?duplicar=<?= (int) $promocion['id'] ?>">
                                Duplicar
                            </a>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </section>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>
