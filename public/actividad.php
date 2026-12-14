<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/permisos.php';
require_once __DIR__ . '/../core/ActivityLogger.php';

requireLogin();
requireRol(['administrador']);

$activityLogger = new ActivityLogger($db);

$moduloFiltro = trim($_GET['modulo'] ?? '');
$usuarioFiltro = getInt('usuario_id');
$fechaDesde = trim($_GET['fecha_desde'] ?? '');
$fechaHasta = trim($_GET['fecha_hasta'] ?? '');

$actividad = $activityLogger->listar(
    $moduloFiltro !== '' ? $moduloFiltro : null,
    $usuarioFiltro ?: null,
    $fechaDesde !== '' ? $fechaDesde : null,
    $fechaHasta !== '' ? $fechaHasta : null,
    300
);

$usuarios = $activityLogger->listarUsuarios();
$modulos = $activityLogger->modulosDisponibles();

require_once __DIR__
    . '/../app/views/actividad/index.php';
