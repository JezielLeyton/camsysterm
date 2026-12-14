<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/auth.php';
requireLogin();
require_once __DIR__ . '/../config/permisos.php';

requireRol([
    'administrador',
    'contador'
]);
require_once __DIR__ . '/../app/controllers/ConfiguracionRemuneracionController.php';

$controller = new ConfiguracionRemuneracionController($db);

if (post('actualizar') !== null) {
    $controller->actualizar($_POST);
    redirect('configuracion_remuneraciones.php');
}

$config = $controller->actual();

require_once __DIR__ . '/../app/views/configuracion_remuneraciones/index.php';
