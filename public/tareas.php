<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/permisos.php';

requireLogin();
requirePermiso('tareas');

require_once __DIR__ . '/../app/controllers/TareaController.php';

$controller = new TareaController($db);

$usuarioId = (int) $_SESSION['usuario_id'];
$rolActual = $_SESSION['usuario_rol'] ?? '';

/* =========================================
   CREAR TAREA
========================================= */

if (post('crear') !== null) {

    $titulo = trim($_POST['titulo'] ?? '');

    if ($titulo === '') {
        die('El título de la tarea es obligatorio.');
    }

    $tareaId = $controller->store(
        $_POST,
        $usuarioId
    );

    redirect('tareas.php?ver=' . $tareaId);
}

/* =========================================
   ACTUALIZAR TAREA
========================================= */

if (post('actualizar') !== null) {

    $tareaId = postInt('id');

    $tarea = $controller->find($tareaId);

    if (!$tarea) {
        die('Tarea no encontrada.');
    }

    if (!$controller->puedeEditar(
        $tarea,
        $usuarioId,
        $rolActual
    )) {
        http_response_code(403);
        die('No tienes permiso para editar esta tarea.');
    }

    $controller->update(
        $_POST,
        $usuarioId
    );

    redirect('tareas.php?ver=' . $tareaId);
}

/* =========================================
   CAMBIAR ESTADO
========================================= */

if (post('cambiar_estado') !== null) {

    $tareaId = postInt('id');
    $estado = trim($_POST['estado'] ?? '');

    $tarea = $controller->find($tareaId);

    if (!$tarea) {
        die('Tarea no encontrada.');
    }

    if (!$controller->puedeVer(
        $tarea,
        $usuarioId,
        $rolActual
    )) {
        http_response_code(403);
        die('No tienes permiso para modificar esta tarea.');
    }

    $controller->cambiarEstado(
        $tareaId,
        $estado,
        $usuarioId
    );

    redirect('tareas.php?ver=' . $tareaId);
}

/* =========================================
   ELIMINAR
========================================= */

$eliminarId = getInt('eliminar');

if ($eliminarId) {

    $tarea = $controller->find($eliminarId);

    if (!$tarea) {
        die('Tarea no encontrada.');
    }

    if (!$controller->puedeEditar(
        $tarea,
        $usuarioId,
        $rolActual
    )) {
        http_response_code(403);
        die('No tienes permiso para eliminar esta tarea.');
    }

    $controller->delete(
        $eliminarId,
        $usuarioId
    );

    redirect('tareas.php');
}

/* =========================================
   VISTA CREAR
========================================= */

if (get('crear') !== null) {

    $usuarios = $controller->listarUsuariosActivos();

    require_once __DIR__
        . '/../app/views/tareas/create.php';

    exit;
}

/* =========================================
   VISTA EDITAR
========================================= */

$editarId = getInt('editar');

if ($editarId) {

    $tarea = $controller->find($editarId);

    if (!$tarea) {
        die('Tarea no encontrada.');
    }

    if (!$controller->puedeEditar(
        $tarea,
        $usuarioId,
        $rolActual
    )) {
        http_response_code(403);
        die('No tienes permiso para editar esta tarea.');
    }

    $usuarios = $controller->listarUsuariosActivos();

    require_once __DIR__
        . '/../app/views/tareas/edit.php';

    exit;
}

/* =========================================
   VISTA DETALLE
========================================= */

$verId = getInt('ver');

if ($verId) {

    $tarea = $controller->find($verId);

    if (!$tarea) {
        die('Tarea no encontrada.');
    }

    if (!$controller->puedeVer(
        $tarea,
        $usuarioId,
        $rolActual
    )) {
        http_response_code(403);
        die('No tienes permiso para ver esta tarea.');
    }

    $historial = $controller->historial($verId);
    $enlaceModulo = $controller->enlaceModulo($tarea);

    require_once __DIR__
        . '/../app/views/tareas/show.php';

    exit;
}

/* =========================================
   LISTADO
========================================= */

$estadoFiltro = getString('estado');

$estadosPermitidos = [
    'pendiente',
    'en_proceso',
    'finalizada'
];

if (!in_array($estadoFiltro, $estadosPermitidos, true)) {
    $estadoFiltro = null;
}

$tareas = $controller->index(
    $usuarioId,
    $rolActual,
    $estadoFiltro
);

$resumen = $controller->resumenUsuario(
    $usuarioId,
    $rolActual
);

/*
 * Separar las tareas para el tablero.
 */
$tareasPendientes = [];
$tareasEnProceso = [];
$tareasFinalizadas = [];

foreach ($tareas as $tarea) {

    if ($tarea['estado'] === 'pendiente') {
        $tareasPendientes[] = $tarea;
    }

    if ($tarea['estado'] === 'en_proceso') {
        $tareasEnProceso[] = $tarea;
    }

    if ($tarea['estado'] === 'finalizada') {
        $tareasFinalizadas[] = $tarea;
    }
}

require_once __DIR__
    . '/../app/views/tareas/index.php';
