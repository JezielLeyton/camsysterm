<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<link rel="stylesheet" href="/css/styles_actividad.css">

<div class="actividad-page">

    <section class="actividad-header">

        <div>
            <h1>🕘 Actividad del sistema</h1>
            <p>Consulta las acciones importantes realizadas en CAM System.</p>
        </div>

        <a class="btn-secondary" href="/dashboard.php">
            ← Volver al dashboard
        </a>

    </section>

    <form class="actividad-filtros" method="GET" action="/actividad.php">

        <div>
            <label for="modulo">Módulo</label>

            <select id="modulo" name="modulo">
                <option value="">Todos</option>

                <?php foreach ($modulos as $modulo): ?>
                    <option
                        value="<?= e($modulo) ?>"
                        <?= $moduloFiltro === $modulo ? 'selected' : '' ?>>
                        <?= e(ucfirst($modulo)) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label for="usuario_id">Usuario</label>

            <select id="usuario_id" name="usuario_id">
                <option value="">Todos</option>

                <?php foreach ($usuarios as $usuario): ?>
                    <option
                        value="<?= (int) $usuario['id'] ?>"
                        <?= (int) $usuarioFiltro === (int) $usuario['id']
                            ? 'selected'
                            : '' ?>>
                        <?= e($usuario['nombre']) ?>
                        · <?= e(ucfirst($usuario['rol'])) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label for="fecha_desde">Desde</label>

            <input
                id="fecha_desde"
                type="date"
                name="fecha_desde"
                value="<?= e($fechaDesde) ?>">
        </div>

        <div>
            <label for="fecha_hasta">Hasta</label>

            <input
                id="fecha_hasta"
                type="date"
                name="fecha_hasta"
                value="<?= e($fechaHasta) ?>">
        </div>

        <button class="btn" type="submit">Filtrar</button>

        <a class="btn-secondary" href="/actividad.php">
            Limpiar
        </a>

    </form>

    <?php if (empty($actividad)): ?>

        <section class="actividad-vacia">
            <div>🕰️</div>
            <h2>No hay actividad registrada</h2>
            <p>Las acciones conectadas al registro aparecerán aquí.</p>
        </section>

    <?php else: ?>

        <section class="actividad-timeline">

            <?php $grupoActual = null; ?>

            <?php foreach ($actividad as $item): ?>

                <?php
                $grupo = $activityLogger->etiquetaFecha(
                    $item['creado_en']
                );
                ?>

                <?php if ($grupo !== $grupoActual): ?>

                    <?php if ($grupoActual !== null): ?>
                        </div>
                    <?php endif; ?>

                    <div class="actividad-grupo">

                        <h2 class="actividad-fecha">
                            <?= e($grupo) ?>
                        </h2>

                    <?php $grupoActual = $grupo; ?>

                <?php endif; ?>

                <?php if (!empty($item['url'])): ?>

                    <a
                        class="actividad-item actividad-item--enlace"
                        href="<?= e($item['url']) ?>">

                <?php else: ?>

                    <article class="actividad-item">

                <?php endif; ?>

                    <div class="actividad-item__icono">
                        <?= e($activityLogger->icono($item['modulo'])) ?>
                    </div>

                    <div class="actividad-item__contenido">

                        <div class="actividad-item__cabecera">

                            <strong>
                                <?= e($item['accion']) ?>
                            </strong>

                            <time>
                                <?= e(
                                    $activityLogger->tiempoTranscurrido(
                                        $item['creado_en']
                                    )
                                ) ?>
                            </time>

                        </div>

                        <p><?= e($item['descripcion']) ?></p>

                        <div class="actividad-item__meta">

                            <span>
                                <?= e(
                                    $item['usuario_nombre']
                                    ?? 'Sistema'
                                ) ?>
                            </span>

                            <span>
                                <?= e(ucfirst($item['modulo'])) ?>
                            </span>

                            <span>
                                <?= e(
                                    date(
                                        'H:i',
                                        strtotime($item['creado_en'])
                                    )
                                ) ?>
                            </span>

                        </div>

                    </div>

                <?php if (!empty($item['url'])): ?>

                    </a>

                <?php else: ?>

                    </article>

                <?php endif; ?>

            <?php endforeach; ?>

            <?php if ($grupoActual !== null): ?>
                </div>
            <?php endif; ?>

        </section>

    <?php endif; ?>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>
