<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/auth.php';
requireLogin();
require_once __DIR__ . '/../config/permisos.php';

requireRol([
    'administrador',
    'secretaria'
]);
require_once __DIR__ . '/../app/controllers/ProfesorController.php';

$controller = new ProfesorController($db);

/* =========================
   CREATE FORM
========================= */
if (get('crear') !== null) {
    require_once __DIR__ . '/../app/views/profesores/create.php';
    exit;
}

/* =========================
   QUITAR ESPECIALIDAD
========================= */
$quitarId = getInt('quitar');
$editarIdParaQuitar = getInt('editar');

if ($quitarId && $editarIdParaQuitar) {
    $controller->quitarEspecialidad($editarIdParaQuitar, $quitarId);
    redirect('profesores.php?editar=' . $editarIdParaQuitar);
}

/* =========================
   EDIT FORM
========================= */
$editarId = getInt('editar');

if ($editarId) {
    $profesor = $controller->find($editarId);
    $personalLaboral = $controller->personalLaboral($editarId);

    if (!$profesor) {
        die("Profesor no encontrado");
    }

    $especialidades = $controller->listarEspecialidades();
    $esp_profesor = $controller->getEspecialidadesProfesor($editarId);

    require_once __DIR__ . '/../app/views/profesores/edit.php';
    exit;
}

/* =========================
   ASIGNAR ESPECIALIDAD
========================= */
if (post('asignar') !== null) {
    $profesorId = postInt('profesor_id');
    $especialidadId = postInt('especialidad_id');

    if ($profesorId && $especialidadId) {
        $controller->asignarEspecialidad($profesorId, $especialidadId);
    }

    redirect('profesores.php?editar=' . $profesorId);
}

/* =========================
   GUARDAR NUEVO
========================= */
if (post('crear') !== null) {
    $controller->store($_POST);
    redirect('profesores.php');
}

/* =========================
   ACTUALIZAR
========================= */
if (post('actualizar') !== null) {
    $controller->update($_POST);

    $profesorId = postInt('id');
    $profesor = $controller->find($profesorId);

    if ($profesor) {
        $controller->guardarPersonalLaboral($profesor, $_POST);
    }

    redirect('profesores.php');
}

/* =========================
   ELIMINAR
========================= */
$eliminarId = getInt('eliminar');

if ($eliminarId) {
    $controller->delete($eliminarId);
    redirect('profesores.php');
}

/* =========================
   LISTADO
========================= */
$pagina = getInt('pagina', 1);
$porPagina = 20;

if ($pagina < 1) {
    $pagina = 1;
}

$profesores = $controller->index($pagina, $porPagina);
$totalRegistros = $controller->totalProfesores();
$totalPaginas = ceil($totalRegistros / $porPagina);

require_once __DIR__ . '/../app/views/profesores/index.php';
