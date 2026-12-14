<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/auth.php';
requireLogin();
require_once __DIR__ . '/../config/permisos.php';

requireRol([
    'administrador',
    'contador'
]);
require_once __DIR__ . '/../app/controllers/PrecioController.php';

$db = (new Database())->getConnection();
$controller = new PrecioController($db);

/* =========================
   CREAR
========================= */

if (post('crear') !== null) {
    $controller->store($_POST);
    redirect('precios.php');
}

/* =========================
   ACTUALIZAR
========================= */

if (post('actualizar') !== null) {
    $controller->update($_POST);
    redirect('precios.php');
}

/* =========================
   ELIMINAR
========================= */

$eliminarId = getInt('eliminar');

if ($eliminarId) {
    $controller->delete($eliminarId);
    redirect('precios.php');
}

/* =========================
   FORMULARIOS
========================= */

if (get('crear') !== null) {
    require_once __DIR__ . '/../app/views/precios/create.php';
    exit;
}

$editarId = getInt('editar');

if ($editarId) {

    $precio = $controller->find($editarId);

    if (!$precio) {
        die("Precio no encontrado");
    }

    require_once __DIR__ . '/../app/views/precios/edit.php';
    exit;
}

/* =========================
   LISTAR
========================= */

$precios = $controller->index();

require_once __DIR__ . '/../app/views/precios/index.php';
