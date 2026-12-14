<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/permisos.php';

requireLogin();
requireRol('administrador');

require_once __DIR__ . '/../app/controllers/UsuarioController.php';

$controller = new UsuarioController($db);

if (post('crear') !== null) {
    $controller->store($_POST);
    redirect('usuarios.php');
}

if (post('actualizar') !== null) {
    $controller->update($_POST);
    redirect('usuarios.php');
}

if (post('cambiar_password') !== null) {
    $controller->cambiarPassword(
        postInt('id'),
        $_POST['password']
    );

    redirect('usuarios.php?editar=' . postInt('id'));
}

$eliminarId = getInt('eliminar');

if ($eliminarId) {
    $controller->delete($eliminarId);
    redirect('usuarios.php');
}

if (get('crear') !== null) {
    require_once __DIR__ . '/../app/views/usuarios/crear.php';
    exit;
}

$editarId = getInt('editar');

if ($editarId) {
    $usuario = $controller->find($editarId);

    if (!$usuario) {
        die('Usuario no encontrado');
    }

    require_once __DIR__ . '/../app/views/usuarios/editar.php';
    exit;
}

$usuarios = $controller->index();

require_once __DIR__ . '/../app/views/usuarios/index.php';
