<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/auth.php';

requireLogin();

require_once __DIR__ . '/../app/controllers/NotificacionController.php';

$controller = new NotificacionController($db);

$usuarioId = (int) $_SESSION['usuario_id'];

/* =========================================
   ABRIR NOTIFICACIÓN
========================================= */

$abrirId = getInt('abrir');

if ($abrirId) {
    $notificacion = $controller->find($abrirId);

    if (
        !$notificacion
        || !$controller->perteneceUsuario(
            $notificacion,
            $usuarioId
        )
    ) {
        http_response_code(404);
        die('Notificación no encontrada.');
    }

    $controller->marcarLeida(
        $abrirId,
        $usuarioId
    );

    $destino = trim($notificacion['url'] ?? '');

    /*
     * Solo permitimos rutas internas para evitar
     * redirecciones hacia sitios externos.
     */
    if (
        $destino !== ''
        && str_starts_with($destino, '/')
        && !str_starts_with($destino, '//')
    ) {
        header('Location: ' . $destino);
        exit;
    }

    redirect('notificaciones.php');
}

/* =========================================
   MARCAR UNA COMO LEÍDA
========================================= */

$marcarLeidaId = getInt('marcar_leida');

if ($marcarLeidaId) {
    $controller->marcarLeida(
        $marcarLeidaId,
        $usuarioId
    );

    redirect('notificaciones.php');
}

/* =========================================
   MARCAR TODAS COMO LEÍDAS
========================================= */

if (get('marcar_todas') !== null) {
    $controller->marcarTodasLeidas($usuarioId);

    redirect('notificaciones.php');
}

/* =========================================
   ELIMINAR
========================================= */

$eliminarId = getInt('eliminar');

if ($eliminarId) {
    $controller->eliminar(
        $eliminarId,
        $usuarioId
    );

    redirect('notificaciones.php');
}

/* =========================================
   LISTADO
========================================= */

$notificaciones = $controller->listarUsuario(
    $usuarioId,
    100
);

$totalNoLeidas = $controller->contarNoLeidas(
    $usuarioId
);

require_once __DIR__
    . '/../app/views/notificaciones/index.php';
