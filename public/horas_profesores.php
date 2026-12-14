<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/auth.php';
requireLogin();
require_once __DIR__ . '/../config/permisos.php';

requireRol([
    'administrador',
    'contador'
]);
require_once __DIR__ . '/../app/controllers/HorasProfesorController.php';

$controller = new HorasProfesorController($db);

$periodo = getString('periodo', date('Y-m'));
if (post('generar_periodo') !== null) {
    $controller->generarPeriodo(post('periodo'));
    redirect('horas_profesores.php?periodo=' . post('periodo'));
}

$ajustarId = getInt('ajustar');

if ($ajustarId) {
    $detalle = $controller->find($ajustarId);

    if (!$detalle) {
        die("Registro no encontrado");
    }

    require_once __DIR__ . '/../app/views/horas_profesores/ajustar.php';
    exit;
}

if (post('ajustar') !== null) {
    $controller->ajustar($_POST);
    redirect('horas_profesores.php?periodo=' . post('periodo'));
}
$detalleProfesorId = getInt('detalle');

if ($detalleProfesorId) {
    $detalles = $controller->detallePorProfesor($detalleProfesorId, $periodo);

    require_once __DIR__ . '/../app/views/horas_profesores/detalle.php';
    exit;
}

$resumen = $controller->resumenPorProfesor($periodo);

require_once __DIR__ . '/../app/views/horas_profesores/index.php';
