<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/permisos.php';
require_once __DIR__ . '/../app/controllers/TesoreriaController.php';

requireLogin();
requireRol(['administrador', 'contador']);

$controller = new TesoreriaController($db);
$usuarioId = (int) $_SESSION['usuario_id'];
$error = null;

if (post('registrar_entrada') !== null) {
    try {
        $cuentaId = postInt('cuenta_id');
        $controller->entrada($_POST, $usuarioId);

        redirect(
            'tesoreria.php?cuenta='
            . $cuentaId
            . '&guardado=1'
        );
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

if (post('registrar_salida') !== null) {
    try {
        $cuentaId = postInt('cuenta_id');
        $controller->salida($_POST, $usuarioId);

        redirect(
            'tesoreria.php?cuenta='
            . $cuentaId
            . '&guardado=1'
        );
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

if (post('transferir') !== null) {
    try {
        $codigo = $controller->transferir(
            $_POST,
            $usuarioId
        );

        redirect(
            'tesoreria.php?transferencia_ok='
            . urlencode($codigo)
        );
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

if (get('transferir') !== null) {
    $cuentas = $controller->cuentasActivas();

    require_once __DIR__
        . '/../app/views/tesoreria/transferir.php';

    exit;
}

$cuentaId = getInt('cuenta');

if ($cuentaId) {
    $cuenta = $controller->cuenta($cuentaId);

    if (!$cuenta) {
        die('Cuenta de tesorería no encontrada.');
    }

    $periodo = getString('periodo', date('Y-m'));

    if (!preg_match('/^\d{4}-\d{2}$/', $periodo)) {
        $periodo = date('Y-m');
    }

    $movimientos = $controller->movimientos(
        $cuentaId,
        $periodo
    );

    require_once __DIR__
        . '/../app/views/tesoreria/cuenta.php';

    exit;
}

$resumen = $controller->resumen();
$cuentas = $resumen['cuentas'];
$saldoTotal = $resumen['saldo_total'];
$ultimosMovimientos = $resumen['ultimos_movimientos'];

require_once __DIR__
    . '/../app/views/tesoreria/index.php';
