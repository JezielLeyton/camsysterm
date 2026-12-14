<?php

$tiempoTranscurrido = static function (?string $fecha): string {
    if (!$fecha) {
        return '';
    }

    $timestamp = strtotime($fecha);

    if ($timestamp === false) {
        return '';
    }

    $diferencia = time() - $timestamp;

    if ($diferencia < 60) {
        return 'Hace unos segundos';
    }

    if ($diferencia < 3600) {
        $minutos = (int) floor($diferencia / 60);

        return 'Hace ' . $minutos
            . ($minutos === 1 ? ' minuto' : ' minutos');
    }

    if ($diferencia < 86400) {
        $horas = (int) floor($diferencia / 3600);

        return 'Hace ' . $horas
            . ($horas === 1 ? ' hora' : ' horas');
    }

    if ($diferencia < 604800) {
        $dias = (int) floor($diferencia / 86400);

        return 'Hace ' . $dias
            . ($dias === 1 ? ' día' : ' días');
    }

    return date('d-m-Y H:i', $timestamp);
};

$iconosNotificacion = [
    'info' => 'ℹ️',
    'exito' => '✅',
    'advertencia' => '⚠️',
    'error' => '❌',
    'tarea' => '📝',
];
?>

<div class="notification-center">

    <button
        class="notification-button"
        id="notificationButton"
        type="button"
        aria-label="Abrir notificaciones"
        aria-expanded="false"
        aria-controls="notificationDropdown">

        <span aria-hidden="true">🔔</span>

        <?php if ($totalNotificaciones > 0): ?>

            <span class="notification-count">
                <?= $totalNotificaciones > 99
                    ? '99+'
                    : (int) $totalNotificaciones ?>
            </span>

        <?php endif; ?>

    </button>

    <div
        class="notification-dropdown"
        id="notificationDropdown"
        hidden>

        <div class="notification-dropdown__header">

            <div>
                <strong>Notificaciones</strong>

                <small>
                    <?= (int) $totalNotificaciones ?> sin leer
                </small>
            </div>

            <?php if ($totalNotificaciones > 0): ?>

                <a href="/notificaciones.php?marcar_todas=1">
                    Marcar todas
                </a>

            <?php endif; ?>

        </div>

        <div class="notification-dropdown__content">

            <?php if (empty($ultimasNotificaciones)): ?>

                <div class="notification-empty">
                    <span>🔕</span>

                    <p>No tienes notificaciones nuevas.</p>
                </div>

            <?php else: ?>

                <?php foreach ($ultimasNotificaciones as $notificacion): ?>

                    <?php
                    $tipo = $notificacion['tipo'] ?? 'info';

                    $icono = $iconosNotificacion[$tipo] ?? 'ℹ️';

                    $destino = '/notificaciones.php?abrir='
                        . (int) $notificacion['id'];
                    ?>

                    <a
                        class="notification-item notification-item--<?= e($tipo) ?>"
                        href="<?= e($destino) ?>">

                        <span class="notification-item__icon">
                            <?= $icono ?>
                        </span>

                        <span class="notification-item__body">

                            <strong>
                                <?= e($notificacion['titulo']) ?>
                            </strong>

                            <?php if (!empty($notificacion['mensaje'])): ?>

                                <span class="notification-item__message">
                                    <?= e($notificacion['mensaje']) ?>
                                </span>

                            <?php endif; ?>

                            <small>
                                <?= e(
                                    $tiempoTranscurrido(
                                        $notificacion['creado_en'] ?? null
                                    )
                                ) ?>
                            </small>

                        </span>

                    </a>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

        <div class="notification-dropdown__footer">
            <a href="/notificaciones.php">
                Ver todas las notificaciones
            </a>
        </div>

    </div>

</div>