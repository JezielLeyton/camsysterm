<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/auth.php';
requireLogin();
require_once __DIR__ . '/../config/permisos.php';

requireRol([
    'administrador',
    'contador'
]);
require_once __DIR__ . '/../app/controllers/PersonalController.php';

$controller = new PersonalController($db);

if (post('crear') !== null) {
    $controller->store($_POST);
    redirect('personal.php');
}

if (post('actualizar') !== null) {
    $controller->update($_POST);
    redirect('personal.php');
}

$eliminarId = getInt('eliminar');

if ($eliminarId) {
    $controller->delete($eliminarId);
    redirect('personal.php');
}

if (get('crear') !== null) {
    $profesores = $controller->listarProfesoresDisponibles()->fetchAll(PDO::FETCH_ASSOC);
    $afps = $controller->listarAfp()->fetchAll(PDO::FETCH_ASSOC);

    require_once __DIR__ . '/../app/views/personal/create.php';
    exit;
}

$editarId = getInt('editar');

if ($editarId) {
    $profesores = $controller->listarProfesoresParaEditar($editarId)->fetchAll(PDO::FETCH_ASSOC);
    $afps = $controller->listarAfp()->fetchAll(PDO::FETCH_ASSOC);
    $personal = $controller->find($editarId);

    if (!$personal) {
        die("Personal no encontrado");
    }

    require_once __DIR__ . '/../app/views/personal/edit.php';
    exit;
}

$busqueda = getString('busqueda', null);
$cargo = getString('cargo', null);
$activo = get('activo', null);

$pagina = getInt('pagina', 1);
$porPagina = 20;

if ($pagina < 1) {
    $pagina = 1;
}

$personas = $controller->index($busqueda, $cargo, $activo, $pagina, $porPagina);

$totalRegistros = $controller->totalPersonal($busqueda, $cargo, $activo);
$totalPaginas = ceil($totalRegistros / $porPagina);

require_once __DIR__ . '/../app/views/personal/index.php';
