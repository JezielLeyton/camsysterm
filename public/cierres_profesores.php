<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/auth.php';
requireLogin();
require_once __DIR__ . '/../config/permisos.php';

requireRol([
    'administrador',
    'contador'
]);
require_once __DIR__ . '/../app/controllers/CierreProfesorController.php';

$controller = new CierreProfesorController($db);

$periodo = getString('periodo', date('Y-m'));

if (post('generar') !== null) {
    $controller->generarCierreMensual(post('periodo'));
    redirect('cierres_profesores.php?periodo=' . post('periodo'));
}

$cierres = $controller->listarPorPeriodo($periodo);
$resumenMensual = $controller->resumenMensual($periodo);
require_once __DIR__ . '/../app/views/cierres_profesores/listarPorPeriodo.php';
