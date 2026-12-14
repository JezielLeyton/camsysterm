<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/auth.php';
requireLogin();
require_once __DIR__ . '/../app/controllers/SalaController.php';

$controller = new SalaController($db);

/* =========================
   CREATE
========================= */

if (get('crear') !== null) {
    require_once __DIR__ . '/../app/views/salas/create.php';
    exit;
}

/* =========================
   EDIT
========================= */

$editarId = getInt('editar');

if ($editarId) {

    $sala = $controller->find($editarId);

    if (!$sala) {
        die("Sala no encontrada");
    }

    require_once __DIR__ . '/../app/views/salas/edit.php';
    exit;
}

/* =========================
   STORE
========================= */

if (post('crear') !== null) {
    $controller->store($_POST);
    redirect('salas.php');
}

/* =========================
   UPDATE
========================= */

if (post('actualizar') !== null) {
    $controller->update($_POST);
    redirect('salas.php');
}

/* =========================
   DELETE
========================= */

$eliminarId = getInt('eliminar');

if ($eliminarId) {
    $controller->delete($eliminarId);
    redirect('salas.php');
}

/* =========================
   INDEX
========================= */

$salas = $controller->index();

require_once __DIR__ . '/../app/views/salas/index.php';
