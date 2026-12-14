<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/auth.php';
requireLogin();
require_once __DIR__ . '/../config/permisos.php';

requireRol([
    'administrador',
    'secretaria'
]);
require_once __DIR__ . '/../app/controllers/MorosoController.php';

$db = (new Database())->getConnection();
$controller = new MorosoController($db);

$detalleId = getInt('detalle');

if ($detalleId) {
    $cuentas = $controller->detalle($detalleId);
    require_once __DIR__ . '/../app/views/morosos/detalle.php';
    exit;
}

$morosos = $controller->index();

require_once __DIR__ . '/../app/views/morosos/index.php';
