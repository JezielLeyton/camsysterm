<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../app/controllers/DiaClaseController.php';

requireLogin();

$controller = new DiaClaseController($db);

if (post('actualizar') !== null) {
    $controller->update($_POST);
    redirect('dias_clases.php');
}

$editarId = getInt('editar');

if ($editarId) {
    $dia = $controller->find($editarId);

    if (!$dia) {
        die("Día no encontrado");
    }

    require_once __DIR__ . '/../app/views/dias_clases/editar.php';
    exit;
}

$dias = $controller->index();

require_once __DIR__ . '/../app/views/dias_clases/listar.php';
