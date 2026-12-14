<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/permisos.php';
require_once __DIR__ . '/../app/controllers/PromocionController.php';

requireLogin();
requirePermiso('promociones');

$controller = new PromocionController($db);
$usuarioId = (int) $_SESSION['usuario_id'];
$error = null;

if (post('crear') !== null) {
    try {
        $id = $controller->store(
            $_POST,
            $usuarioId
        );

        redirect(
            'promociones.php?ver='
            . $id
            . '&creada=1'
        );
    } catch (Throwable $e) {
        $error = $e->getMessage();
        $modalidades = $controller
            ->modalidadesDisponibles();

        require_once __DIR__
            . '/../app/views/promociones/create.php';

        exit;
    }
}

if (post('actualizar') !== null) {
    try {
        $id = postInt('id');

        $controller->update(
            $_POST,
            $usuarioId
        );

        redirect(
            'promociones.php?ver='
            . $id
            . '&actualizada=1'
        );
    } catch (Throwable $e) {
        $error = $e->getMessage();
        $promocion = array_merge(
            $controller->find(postInt('id')) ?: [],
            $_POST
        );
        $modalidades = $controller
            ->modalidadesDisponibles();

        require_once __DIR__
            . '/../app/views/promociones/edit.php';

        exit;
    }
}

if (post('cambiar_estado') !== null) {
    try {
        $id = postInt('id');

        $controller->cambiarEstado(
            $id,
            trim($_POST['estado'] ?? ''),
            $usuarioId
        );

        redirect(
            'promociones.php?ver=' . $id
        );
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

$duplicarId = getInt('duplicar');

if ($duplicarId) {
    try {
        $nuevoId = $controller->duplicar(
            $duplicarId,
            $usuarioId
        );

        redirect(
            'promociones.php?editar='
            . $nuevoId
            . '&duplicada=1'
        );
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

if (get('crear') !== null) {
    $modalidades = $controller
        ->modalidadesDisponibles();

    require_once __DIR__
        . '/../app/views/promociones/create.php';

    exit;
}

$editarId = getInt('editar');

if ($editarId) {
    $promocion = $controller->find($editarId);

    if (!$promocion) {
        die('Promoción no encontrada.');
    }

    $modalidades = $controller
        ->modalidadesDisponibles();

    require_once __DIR__
        . '/../app/views/promociones/edit.php';

    exit;
}

$verId = getInt('ver');

if ($verId) {
    $promocion = $controller->find($verId);

    if (!$promocion) {
        die('Promoción no encontrada.');
    }

    $alumnos = $controller
        ->alumnosPromocion($verId);

    require_once __DIR__
        . '/../app/views/promociones/show.php';

    exit;
}

$estadoFiltro = getString('estado');
$promociones = $controller->index(
    $estadoFiltro ?: null
);
$resumen = $controller->resumen();

require_once __DIR__
    . '/../app/views/promociones/index.php';
