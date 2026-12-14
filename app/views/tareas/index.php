<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<link rel="stylesheet" href="/css/styles_tareas.css">

<?php

function fechaTarea(?string $fecha): string
{
    if (!$fecha) {
        return 'Sin fecha límite';
    }

    return date('d-m-Y H:i', strtotime($fecha));
}

function tareaVencida(array $tarea): bool
{
    return $tarea['estado'] !== 'finalizada'
        && !empty($tarea['fecha_limite'])
        && strtotime($tarea['fecha_limite']) < time();
}

function textoEstado(string $estado): string
{
    return match ($estado) {
        'pendiente' => 'Pendiente',
        'en_proceso' => 'En proceso',
        'finalizada' => 'Finalizada',
        default => ucfirst($estado)
    };
}

function textoPrioridad(string $prioridad): string
{
    return match ($prioridad) {
        'alta' => 'Alta',
        'media' => 'Media',
        'baja' => 'Baja',
        default => ucfirst($prioridad)
    };
}

function renderTarea(array $tarea): void
{
    $vencida = tareaVencida($tarea);
    $descripcion = trim($tarea['descripcion'] ?? '');

    if (mb_strlen($descripcion) > 110) {
        $descripcion = mb_substr($descripcion, 0, 110) . '…';
    }
?>

    <article
        class="tarea-postit
               tarea-postit--<?= e($tarea['prioridad']) ?>
               <?= $vencida ? 'tarea-postit--vencida' : '' ?>">

        <div class="tarea-postit__header">

            <div>
                <span class="tarea-tipo">
                    <?= $tarea['tipo'] === 'recordatorio'
                        ? '📌 Recordatorio'
                        : '📝 Tarea' ?>
                </span>

                <?php if ($vencida): ?>
                    <span class="tarea-vencida">
                        ⚠ Vencida
                    </span>
                <?php endif; ?>
            </div>

            <span class="tarea-prioridad tarea-prioridad--<?= e($tarea['prioridad']) ?>">
                <?= e(textoPrioridad($tarea['prioridad'])) ?>
            </span>

        </div>

        <h3><?= e($tarea['titulo']) ?></h3>

        <?php if ($descripcion !== ''): ?>
            <p class="tarea-descripcion">
                <?= e($descripcion) ?>
            </p>
        <?php endif; ?>

        <div class="tarea-datos">

            <p>
                <strong>Creó:</strong>
                <?= e($tarea['creador_nombre']) ?>
            </p>

            <p>
                <strong>Responsable:</strong>
                <?= !empty($tarea['responsable_nombre'])
                    ? e($tarea['responsable_nombre'])
                    : 'Sin asignar' ?>
            </p>

            <p>
                <strong>Vence:</strong>
                <?= e(fechaTarea($tarea['fecha_limite'])) ?>
            </p>

        </div>

        <div class="tarea-postit__acciones">

            <a
                class="tarea-btn tarea-btn--abrir"
                href="tareas.php?ver=<?= (int) $tarea['id'] ?>">
                Abrir
            </a>

            <?php if (
                (int) $tarea['creador_id'] === (int) $_SESSION['usuario_id']
                || esAdmin()
            ): ?>

                <a
                    class="tarea-btn tarea-btn--editar"
                    href="tareas.php?editar=<?= (int) $tarea['id'] ?>">
                    Editar
                </a>

            <?php endif; ?>

        </div>

        <form
            class="tarea-cambiar-estado"
            method="POST"
            action="tareas.php">

            <input type="hidden" name="cambiar_estado" value="1">
            <input type="hidden" name="id" value="<?= (int) $tarea['id'] ?>">

            <label for="estado-<?= (int) $tarea['id'] ?>">
                Cambiar estado
            </label>

            <div class="tarea-estado-control">

                <select
                    id="estado-<?= (int) $tarea['id'] ?>"
                    name="estado">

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

                <button type="submit">
                    Guardar
                </button>

            </div>

        </form>

    </article>

<?php
}
?>

<div class="tareas-page">

    <section class="tareas-header">

        <div>
            <h1>📝 Centro de tareas</h1>

            <p>
                Organiza tareas, recordatorios y responsabilidades del equipo.
            </p>
        </div>

        <a class="btn" href="tareas.php?crear">
            + Nueva tarea
        </a>

    </section>

    <section class="tareas-resumen">

        <a
            href="tareas.php?estado=pendiente"
            class="tarea-resumen-card tarea-resumen-card--pendiente">

            <span>Pendientes</span>
            <strong><?= (int) $resumen['pendientes'] ?></strong>

        </a>

        <a
            href="tareas.php?estado=en_proceso"
            class="tarea-resumen-card tarea-resumen-card--proceso">

            <span>En proceso</span>
            <strong><?= (int) $resumen['en_proceso'] ?></strong>

        </a>

        <a
            href="tareas.php?estado=finalizada"
            class="tarea-resumen-card tarea-resumen-card--finalizada">

            <span>Finalizadas hoy</span>
            <strong><?= (int) $resumen['finalizadas_hoy'] ?></strong>

        </a>

        <a
            href="tareas.php"
            class="tarea-resumen-card tarea-resumen-card--vencida">

            <span>Vencidas</span>
            <strong><?= (int) $resumen['vencidas'] ?></strong>

        </a>

    </section>

    <section class="tareas-filtros">

        <a
            href="tareas.php"
            class="<?= empty($estadoFiltro) ? 'activo' : '' ?>">
            Todas
        </a>

        <a
            href="tareas.php?estado=pendiente"
            class="<?= $estadoFiltro === 'pendiente' ? 'activo' : '' ?>">
            Pendientes
        </a>

        <a
            href="tareas.php?estado=en_proceso"
            class="<?= $estadoFiltro === 'en_proceso' ? 'activo' : '' ?>">
            En proceso
        </a>

        <a
            href="tareas.php?estado=finalizada"
            class="<?= $estadoFiltro === 'finalizada' ? 'activo' : '' ?>">
            Finalizadas
        </a>

    </section>

    <section class="tareas-tablero">

        <div class="tareas-columna tareas-columna--pendiente">

            <div class="tareas-columna__header">
                <h2>⏳ Pendientes</h2>
                <span><?= count($tareasPendientes) ?></span>
            </div>

            <div class="tareas-columna__contenido">

                <?php if (empty($tareasPendientes)): ?>

                    <div class="tareas-vacio">
                        No hay tareas pendientes.
                    </div>

                <?php else: ?>

                    <?php foreach ($tareasPendientes as $tarea): ?>
                        <?php renderTarea($tarea); ?>
                    <?php endforeach; ?>

                <?php endif; ?>

            </div>

        </div>

        <div class="tareas-columna tareas-columna--proceso">

            <div class="tareas-columna__header">
                <h2>🔄 En proceso</h2>
                <span><?= count($tareasEnProceso) ?></span>
            </div>

            <div class="tareas-columna__contenido">

                <?php if (empty($tareasEnProceso)): ?>

                    <div class="tareas-vacio">
                        No hay tareas en proceso.
                    </div>

                <?php else: ?>

                    <?php foreach ($tareasEnProceso as $tarea): ?>
                        <?php renderTarea($tarea); ?>
                    <?php endforeach; ?>

                <?php endif; ?>

            </div>

        </div>

        <div class="tareas-columna tareas-columna--finalizada">

            <div class="tareas-columna__header">
                <h2>✅ Finalizadas</h2>
                <span><?= count($tareasFinalizadas) ?></span>
            </div>

            <div class="tareas-columna__contenido">

                <?php if (empty($tareasFinalizadas)): ?>

                    <div class="tareas-vacio">
                        No hay tareas finalizadas.
                    </div>

                <?php else: ?>

                    <?php foreach ($tareasFinalizadas as $tarea): ?>
                        <?php renderTarea($tarea); ?>
                    <?php endforeach; ?>

                <?php endif; ?>

            </div>

        </div>

    </section>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>