<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/auth.php';
requireLogin();
require_once __DIR__ . '/../config/permisos.php';

requireRol([
    'administrador',
    'secretaria'
]);
require_once __DIR__ . '/../app/controllers/ApoderadoController.php';

$controller = new ApoderadoController($db);

/* CREATE FORM */
if (get('crear') !== null) {
    require_once __DIR__ . '/../app/views/apoderados/create.php';
    exit;
}

/* EDIT FORM */
$editarId = getInt('editar');

if ($editarId) {
    $apoderado = $controller->find($editarId);
    require_once __DIR__ . '/../app/views/apoderados/edit.php';
    exit;
}

/* GUARDAR */
if (post('crear') !== null) {
    $controller->store($_POST);
    redirect('/apoderados.php');
}

/* ACTUALIZAR */
if (post('actualizar') !== null) {
    $controller->update($_POST);
    redirect('/apoderados.php');
}

/* ELIMINAR */
$eliminarId = getInt('eliminar');

if ($eliminarId) {
    $controller->delete($eliminarId);
    redirect('/apoderados.php');
}

/* LISTAR */
$pagina = getInt('pagina', 1);
$porPagina = 20;

if ($pagina < 1) {
    $pagina = 1;
}

$apoderados = $controller->index($pagina, $porPagina);
$totalRegistros = $controller->totalApoderados();
$totalPaginas = ceil($totalRegistros / $porPagina);

require_once __DIR__ . '/../app/views/apoderados/index.php';
