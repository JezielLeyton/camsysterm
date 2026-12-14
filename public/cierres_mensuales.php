<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/permisos.php';
require_once __DIR__ . '/../app/controllers/CierreMensualController.php';

requireLogin();
requireRol([
    'administrador',
    'contador'
]);

$controller = new CierreMensualController($db);

$usuarioId = (int) $_SESSION['usuario_id'];
$error = null;

/* =========================================
   CALCULAR VISTA PREVIA
========================================= */

if (post('calcular') !== null) {
    try {
        $periodo = trim($_POST['periodo'] ?? '');
        $resumen = $controller->calcular($periodo);

        require_once __DIR__
            . '/../app/views/cierres_mensuales/preview.php';

        exit;
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

/* =========================================
   GUARDAR BORRADOR
========================================= */

if (post('guardar_borrador') !== null) {
    try {
        $periodo = trim($_POST['periodo'] ?? '');

        $cierreId = $controller->guardarBorrador(
            $periodo,
            $usuarioId,
            $_POST['observacion'] ?? null
        );

        redirect(
            'cierres_mensuales.php?ver='
            . $cierreId
            . '&borrador=1'
        );
    } catch (Throwable $e) {
        $error = $e->getMessage();

        try {
            $resumen = $controller->calcular(
                trim($_POST['periodo'] ?? '')
            );
        } catch (Throwable $calculoError) {
            $resumen = null;
        }

        if ($resumen) {
            require_once __DIR__
                . '/../app/views/cierres_mensuales/preview.php';

            exit;
        }
    }
}

/* =========================================
   CERRAR MES
========================================= */

if (post('cerrar_mes') !== null) {
    try {
        $cierreId = postInt('cierre_id');

        $controller->cerrar(
            $cierreId,
            trim($_POST['accion_resultado'] ?? 'ninguna'),
            (int) ($_POST['monto_transferir'] ?? 0),
            $usuarioId,
            $_POST['observacion'] ?? null
        );

        redirect(
            'cierres_mensuales.php?ver='
            . $cierreId
            . '&cerrado=1'
        );
    } catch (Throwable $e) {
        $error = $e->getMessage();

        $cierreId = postInt('cierre_id');
        $cierre = $controller->obtener($cierreId);

        if (!$cierre) {
            die('Cierre mensual no encontrado.');
        }

        $detalle = $controller->detalle($cierreId);

        require_once __DIR__
            . '/../app/views/cierres_mensuales/show.php';

        exit;
    }
}

/* =========================================
   ELIMINAR BORRADOR
========================================= */

$eliminarId = getInt('eliminar_borrador');

if ($eliminarId) {
    try {
        $controller->eliminarBorrador(
            $eliminarId,
            $usuarioId
        );

        redirect('cierres_mensuales.php');
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

/* =========================================
   VER CIERRE
========================================= */

$verId = getInt('ver');

if ($verId) {
    $cierre = $controller->obtener($verId);

    if (!$cierre) {
        die('Cierre mensual no encontrado.');
    }

    $detalle = $controller->detalle($verId);

    require_once __DIR__
        . '/../app/views/cierres_mensuales/show.php';

    exit;
}

/* =========================================
   HISTORIAL COMPLETO
========================================= */

if (get('historial') !== null) {
    $cierres = $controller->historial(500);

    require_once __DIR__
        . '/../app/views/cierres_mensuales/historial.php';

    exit;
}

/* =========================================
   INICIO
========================================= */

$cierres = $controller->historial(12);

require_once __DIR__
    . '/../app/views/cierres_mensuales/index.php';
