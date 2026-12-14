<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/auth.php';
requireLogin();
require_once __DIR__ . '/../config/permisos.php';

requireRol([
    'administrador',
    'contador'
]);
require_once __DIR__ . '/../app/controllers/GastoController.php';

$controller = new GastoController($db);

if (post('crear') !== null) {
    $controller->store($_POST);
    redirect('gastos.php');
}

if (post('actualizar') !== null) {
    $controller->update($_POST);
    redirect('gastos.php');
}

$eliminarId = getInt('eliminar');

if ($eliminarId) {
    $controller->delete($eliminarId);
    redirect('gastos.php');
}

if (get('crear') !== null) {
    $categorias = $controller->listarCategorias()->fetchAll(PDO::FETCH_ASSOC);
    require_once __DIR__ . '/../app/views/gastos/create.php';
    exit;
}

$editarId = getInt('editar');

if ($editarId) {
    $gasto = $controller->find($editarId);

    if (!$gasto) {
        die("Gasto no encontrado");
    }

    $categorias = $controller->listarCategorias()->fetchAll(PDO::FETCH_ASSOC);
    require_once __DIR__ . '/../app/views/gastos/edit.php';
    exit;
}

$mes = getString('mes', date('Y-m'));
$categoria_id = getInt('categoria_id');
$metodo = getString('metodo', null);

$gastos = $controller->index($mes, $categoria_id, $metodo);
$categorias = $controller->listarCategorias()->fetchAll(PDO::FETCH_ASSOC);
$resumen = $controller->resumen($mes);

require_once __DIR__ . '/../app/views/gastos/index.php';
