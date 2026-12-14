<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../app/controllers/AfpController.php';

requireLogin();
require_once __DIR__ . '/../config/permisos.php';

requireRol([
    'administrador',
    'contador'
]);

$controller = new AfpController($db);

if (post('crear') !== null) {
    $controller->store($_POST);
    redirect('afp.php');
}

if (post('actualizar') !== null) {
    $controller->update($_POST);
    redirect('afp.php');
}

if (get('crear') !== null) {
    require_once __DIR__ . '/../app/views/afp/crear.php';
    exit;
}

$editarId = getInt('editar');

if ($editarId) {
    $afp = $controller->find($editarId);

    if (!$afp) {
        die("AFP no encontrada");
    }

    require_once __DIR__ . '/../app/views/afp/editar.php';
    exit;
}

$afps = $controller->index();

require_once __DIR__ . '/../app/views/afp/listar.php';
