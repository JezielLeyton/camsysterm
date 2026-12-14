<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<link rel="stylesheet" href="/css/styles_tareas.css">

<?php

function textoEstadoDetalle(string $estado): string
{
    return match ($estado) {
        'pendiente' => 'Pendiente',
        'en_proceso' => 'En proceso',
        'finalizada' => 'Finalizada',
        default => ucfirst($estado)
    };
}

function textoPrioridadDetalle(string $prioridad): string
{
    return match ($prioridad) {
        'alta' => 'Alta',
        'media' => 'Media',
        'baja' => 'Baja',
        default => ucfirst($prioridad)
    };
}

function fechaDetalle(?string $fecha): string
{
    if (!$fecha) {
        return 'Sin fecha registrada';
    }

    return date('d-m-Y H:i', strtotime($fecha));
}

$vencida = $tarea['estado'] !== 'finalizada'
    && !empty($tarea['fecha_limite'])
    && strtotime($tarea['fecha_limite']) < time();

$puedeEditarTarea =
    (int) $tarea['creador_id'] === (int) $_SESSION['usuario_id']
    || esAdmin();
?>

<div class="tarea-detalle-page">

    <section class="tarea-detalle-header">

        <div>
            <a class="tarea-volver" href="tareas.php">
                ← Volver al Centro de Tareas
            </a>

            <h1><?= e($tarea['titulo']) ?></h1>

            <div class="tarea-detalle-etiquetas">

                <span class="tarea-estado-badge tarea-estado-badge--<?= e($tarea['estado']) ?>">
                    <?= e(textoEstadoDetalle($tarea['estado'])) ?>
                </span>

                <span class="tarea-prioridad tarea-prioridad--<?= e($tarea['prioridad']) ?>">
                    Prioridad <?= e(textoPrioridadDetalle($tarea['prioridad'])) ?>
                </span>

                <span class="tarea-tipo-badge">
                    <?= $tarea['tipo'] === 'recordatorio'
                        ? '📌 Recordatorio'
                        : '📝 Tarea' ?>
                </span>

                <?php if ($vencida): ?>
                    <span class="tarea-vencida-badge">
                        ⚠ Vencida
                    </span>
                <?php endif; ?>

            </div>
        </div>

        <div class="tarea-detalle-acciones">

            <?php if ($puedeEditarTarea): ?>

                <a
                    class="btn-secondary"
                    href="tareas.php?editar=<?= (int) $tarea['id'] ?>">
                    ✏️ Editar
                </a>

                <a
                    class="btn-danger"
                    href="tareas.php?eliminar=<?= (int) $tarea['id'] ?>"
                    onclick="return confirm('¿Seguro que deseas eliminar esta tarea?')">
                    🗑️ Eliminar
                </a>

            <?php endif; ?>

        </div>

    </section>

    <section class="tarea-detalle-grid">

        <article class="tarea-detalle-card tarea-detalle-card--principal">

            <h2>Descripción</h2>

            <?php if (!empty($tarea['descripcion'])): ?>

                <div class="tarea-descripcion-completa">
                    <?= nl2br(e($tarea['descripcion'])) ?>
                </div>

            <?php else: ?>

                <p class="tarea-sin-datos">
                    Esta tarea no tiene descripción.
                </p>

            <?php endif; ?>

            <?php if ($enlaceModulo): ?>

                <div class="tarea-modulo-relacionado">

                    <div>
                        <strong>🔗 Registro relacionado</strong>

                        <p>
                            Esta tarea está vinculada al módulo
                            <strong><?= e(ucfirst($tarea['modulo'])) ?></strong>,
                            registro ID <?= (int) $tarea['registro_id'] ?>.
                        </p>
                    </div>

                    <a class="btn" href="<?= e($enlaceModulo) ?>">
                        Abrir registro →
                    </a>

                </div>

            <?php endif; ?>

        </article>

        <aside class="tarea-detalle-card">

            <h2>Información</h2>

            <dl class="tarea-meta-lista">

                <div>
                    <dt>Creada por</dt>
                    <dd>
                        <?= e($tarea['creador_nombre']) ?>

                        <?php if (!empty($tarea['creador_usuario'])): ?>
                            <small>
                                @<?= e($tarea['creador_usuario']) ?>
                            </small>
                        <?php endif; ?>
                    </dd>
                </div>

                <div>
                    <dt>Responsable</dt>
                    <dd>
                        <?php if (!empty($tarea['responsable_nombre'])): ?>

                            <?= e($tarea['responsable_nombre']) ?>

                            <?php if (!empty($tarea['responsable_usuario'])): ?>
                                <small>
                                    @<?= e($tarea['responsable_usuario']) ?>
                                </small>
                            <?php endif; ?>

                        <?php else: ?>

                            Sin asignar

                        <?php endif; ?>
                    </dd>
                </div>

                <div>
                    <dt>Fecha límite</dt>
                    <dd class="<?= $vencida ? 'texto-vencido' : '' ?>">
                        <?= e(fechaDetalle($tarea['fecha_limite'])) ?>
                    </dd>
                </div>

                <div>
                    <dt>Creada</dt>
                    <dd><?= e(fechaDetalle($tarea['creado_en'])) ?></dd>
                </div>

                <div>
                    <dt>Última actualización</dt>
                    <dd><?= e(fechaDetalle($tarea['actualizado_en'])) ?></dd>
                </div>

                <?php if (!empty($tarea['finalizada_en'])): ?>

                    <div>
                        <dt>Finalizada</dt>
                        <dd><?= e(fechaDetalle($tarea['finalizada_en'])) ?></dd>
                    </div>

                <?php endif; ?>

            </dl>

        </aside>

    </section>

    <section class="tarea-detalle-grid tarea-detalle-grid--inferior">

        <article class="tarea-detalle-card">

            <h2>🔄 Cambiar estado</h2>

            <form
                class="tarea-estado-form"
                method="POST"
                action="tareas.php">

                <input type="hidden" name="cambiar_estado" value="1">
                <input type="hidden" name="id" value="<?= (int) $tarea['id'] ?>">

                <label for="estado">Estado actual</label>

                <select id="estado" name="estado">

                    <option
                        value="pendiente"
                        <?= $tarea['estado'] === 'pendiente' ? 'selected' : '' ?>>
                        Pendiente
                    </option>

                    <option
                        value="en_proceso"
                        <?= $tarea['estado'] === 'en_proceso' ? 'selected' : '' ?>>
                        En proceso
                    </option>

                    <option
                        value="finalizada"
                        <?= $tarea['estado'] === 'finalizada' ? 'selected' : '' ?>>
                        Finalizada
                    </option>

                </select>

                <button class="btn" type="submit">
                    Guardar estado
                </button>

            </form>

        </article>

        <article class="tarea-detalle-card">

            <h2>🕒 Historial</h2>

            <?php if (empty($historial)): ?>

                <p class="tarea-sin-datos">
                    Todavía no hay movimientos registrados.
                </p>

            <?php else: ?>

                <div class="tarea-timeline">

                    <?php foreach ($historial as $movimiento): ?>

                        <div class="tarea-timeline-item">

                            <div class="tarea-timeline-punto"></div>

                            <div class="tarea-timeline-contenido">

                                <div class="tarea-timeline-header">

                                    <strong>
                                        <?= e($movimiento['accion']) ?>
                                    </strong>

                                    <time>
                                        <?= e(fechaDetalle($movimiento['creado_en'])) ?>
                                    </time>

                                </div>

                                <p>
                                    <strong>
                                        <?= e($movimiento['usuario_nombre']) ?>
                                    </strong>
                                </p>

                                <?php if (!empty($movimiento['detalle'])): ?>

                                    <p>
                                        <?= e($movimiento['detalle']) ?>
                                    </p>

                                <?php endif; ?>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </article>

    </section>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>