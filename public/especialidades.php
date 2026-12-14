<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/auth.php';
requireLogin();
require_once __DIR__ . '/../app/controllers/EspecialidadController.php';

$db = (new Database())->getConnection();
$controller = new EspecialidadController($db);

/* CREAR FORM */
if (get('crear') !== null) {
    require_once __DIR__ . '/../app/views/especialidades/create.php';
    exit;
}

/* EDIT FORM */
$editarId = getInt('editar');

if ($editarId) {
    $especialidad = $controller->find($editarId);

    if (!$especialidad) {
        die("Especialidad no encontrada");
    }

    require_once __DIR__ . '/../app/views/especialidades/edit.php';
    exit;
}

/* GUARDAR */
if (post('crear') !== null) {
    $controller->store($_POST);
    redirect('especialidades.php');
}

/* ACTUALIZAR */
if (post('actualizar') !== null) {
    $controller->update($_POST);
    redirect('especialidades.php');
}

/* ELIMINAR */
$eliminarId = getInt('eliminar');

if ($eliminarId) {
    $controller->delete($eliminarId);
    redirect('especialidades.php');
}

/* LISTAR */
$especialidades = $controller->index();

require_once __DIR__ . '/../app/views/especialidades/index.php';
