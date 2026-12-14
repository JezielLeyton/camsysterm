<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<link rel="stylesheet" href="/css/styles_notificaciones.css">

<?php

function fechaNotificacion(?string $fecha): string
{
    if (!$fecha) {
        return '';
    }

    $timestamp = strtotime($fecha);

    if ($timestamp === false) {
        return '';
    }

    return date('d-m-Y H:i', $timestamp);
}

$iconos = [
    'info' => 'ℹ️',
    'exito' => '✅',
    'advertencia' => '⚠️',
    'error' => '❌',
    'tarea' => '📝',
];
?>

<div class="notificaciones-page">

    <section class="notificaciones-header">

        <div>
            <h1>🔔 Centro de notificaciones</h1>

            <p>
                Revisa las novedades y actividades importantes
                relacionadas con tu cuenta.
            </p>
        </div>

        <?php if ($totalNoLeidas > 0): ?>

            <a
                class="btn-secondary"
                href="notificaciones.php?marcar_todas=1">

                ✓ Marcar todas como leídas

            </a>

        <?php endif; ?>

    </section>

    <section class="notificaciones-resumen">

        <div class="notificaciones-resumen-card">

            <span>Sin leer</span>

            <strong>
                <?= (int) $totalNoLeidas ?>
            </strong>

        </div>

        <div class="notificaciones-resumen-card">

            <span>Total</span>

            <strong>
                <?= count($notificaciones) ?>
            </strong>

        </div>

    </section>

    <section class="notificaciones-listado">

        <?php if (empty($notificaciones)): ?>

            <div class="notificaciones-vacio">

                <div>🔕</div>

                <h2>No tienes notificaciones</h2>

                <p>
                    Las nuevas tareas y actividades importantes
                    aparecerán en esta sección.
                </p>

            </div>

        <?php else: ?>

            <?php foreach ($notificaciones as $notificacion): ?>

                <?php
                $tipo = $notificacion['tipo'] ?? 'info';
                $icono = $iconos[$tipo] ?? 'ℹ️';
                $esNoLeida = !(int) $notificacion['leida'];
                ?>

                <article
                    class="notificacion-card
                    notificacion-card--<?= e($tipo) ?>
                    <?= $esNoLeida
                        ? 'notificacion-card--no-leida'
                        : '' ?>">

                    <div class="notificacion-card__icono">
                        <?= $icono ?>
                    </div>

                    <div class="notificacion-card__contenido">

                        <div class="notificacion-card__encabezado">

                            <div>

                                <h2>
                                    <?= e($notificacion['titulo']) ?>
                                </h2>

                                <time>
                                    <?= e(
                                        fechaNotificacion(
                                            $notificacion['creado_en']
                                        )
                                    ) ?>
                                </time>

                            </div>

                            <?php if ($esNoLeida): ?>

                                <span class="notificacion-nueva">
                                    Nueva
                                </span>

                            <?php endif; ?>

                        </div>

                        <?php if (!empty($notificacion['mensaje'])): ?>

                            <p class="notificacion-card__mensaje">
                                <?= nl2br(
                                    e($notificacion['mensaje'])
                                ) ?>
                            </p>

                        <?php endif; ?>

                        <div class="notificacion-card__acciones">

                            <?php if (!empty($notificacion['url'])): ?>

                                <a
                                    class="btn"
                                    href="notificaciones.php?abrir=<?= (int) $notificacion['id'] ?>">

                                    Abrir

                                </a>

                            <?php elseif ($esNoLeida): ?>

                                <a
                                    class="btn-secondary"
                                    href="notificaciones.php?marcar_leida=<?= (int) $notificacion['id'] ?>">

                                    Marcar como leída

                                </a>

                            <?php endif; ?>

                            <a
                                class="btn-danger"
                                href="notificaciones.php?eliminar=<?= (int) $notificacion['id'] ?>"
                                onclick="return confirm(
                                    '¿Eliminar esta notificación?'
                                )">

                                Eliminar

                            </a>

                        </div>

                    </div>

                </article>

            <?php endforeach; ?>

        <?php endif; ?>

    </section>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>