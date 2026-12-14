<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/auth.php';
requireLogin();
require_once __DIR__ . '/../config/permisos.php';

requireRol([
    'administrador',
    'marketing'
]);

require_once __DIR__ . '/../app/controllers/EventoAdminController.php';

$controller = new EventoAdminController($db);

/*==========================================
ACCIONES
==========================================*/

if (post('crear') !== null) {

    $controller->store($_POST);

    redirect('eventos_publicos_admin.php');
}

if (post('actualizar') !== null) {

    $controller->update($_POST);

    redirect('eventos_publicos_admin.php');
}

if (post('subir_imagenes') !== null) {

    $eventoId = postInt('evento_id');

    if (!empty($_FILES['imagenes'])) {
        $controller->subirImagenes($eventoId, $_FILES['imagenes']);
    }

    redirect('eventos_publicos_admin.php?editar=' . $eventoId);
}

$eliminarImagenId = getInt('eliminar_imagen');

if ($eliminarImagenId) {

    $eventoId = getInt('evento_id');

    $controller->eliminarImagen($eliminarImagenId);

    redirect('eventos_publicos_admin.php?editar=' . $eventoId);
}

$portadaImagenId = getInt('portada_imagen');

if ($portadaImagenId) {

    $eventoId = getInt('evento_id');

    $controller->marcarPortada($eventoId, $portadaImagenId);

    redirect('eventos_publicos_admin.php?editar=' . $eventoId);
}

/*==========================================
VISTAS
==========================================*/

if (get('crear') !== null) {

    require_once __DIR__ . '/../app/views/eventos_publicos/crear.php';
    exit;
}

$idEditar = getInt('editar');

if ($idEditar) {

    $evento = $controller->find($idEditar);

    if (!$evento) {
        die('Evento no encontrado');
    }

    $imagenes = $controller->imagenes($evento['id']);

    require_once __DIR__ . '/../app/views/eventos_publicos/editar.php';
    exit;
}

/*==========================================
LISTADO
==========================================*/

$eventos = $controller->index();

require_once __DIR__ . '/../app/views/eventos_publicos/listar.php';
