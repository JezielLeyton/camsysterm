<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/auth.php';
requireLogin();
require_once __DIR__ . '/../config/permisos.php';

requireRol([
    'administrador',
    'secretaria',
    'contador'
]);
require_once __DIR__ . '/../app/controllers/CuentaController.php';

$db = (new Database())->getConnection();
$controller = new CuentaController($db);

/* GENERAR CUENTA INDIVIDUAL */
if (post('generar') !== null) {
    $alumnoId = postInt('alumno_id');

    if ($alumnoId) {
        $controller->generarCuenta($alumnoId);
    }

    redirect('cuentas.php');
}

/* GENERAR CUENTAS MASIVO */
if (post('generar_masivo') !== null) {
    $controller->generarCuentasMasivo();
    redirect('cuentas.php');
}

/* AJUSTAR CUENTA */
$ajustarId = getInt('ajustar');

if ($ajustarId) {
    $cuenta = $controller->find($ajustarId);

    if (!$cuenta) {
        die("Cuenta no encontrada");
    }

    require_once __DIR__ . '/../app/views/cuentas/ajustar.php';
    exit;
}

if (post('ajustar_cuenta') !== null) {
    $controller->ajustarCuenta($_POST);
    redirect('cuentas.php');
}

/* PAGAR CUENTA */
$pagarId = getInt('pagar');

if ($pagarId) {
    $cuenta = $controller->find($pagarId);

    if (!$cuenta) {
        die("Cuenta no encontrada");
    }

    require_once __DIR__ . '/../app/views/cuentas/pagar.php';
    exit;
}

/* VER CUENTA */
$verId = getInt('ver');

if ($verId) {
    $cuenta = $controller->find($verId);

    if (!$cuenta) {
        die("Cuenta no encontrada");
    }

    require_once __DIR__ . '/../app/controllers/PagoController.php';

    $pagoController = new PagoController($db);
    $pagos = $pagoController->historialPorCuenta($verId);

    require_once __DIR__ . '/../app/views/cuentas/ver.php';
    exit;
}

/* LISTAR */
$alumno_id = getInt('alumno_id');
$estado = getString('estado', null);

$pagina = getInt('pagina', 1);
$porPagina = 20;

if ($pagina < 1) {
    $pagina = 1;
}

$cuentas = $controller->index($alumno_id, $estado, $pagina, $porPagina);
$totalRegistros = $controller->totalCuentas($alumno_id, $estado);
$totalPaginas = ceil($totalRegistros / $porPagina);

$alumnos = $controller->listarAlumnos()->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/../app/views/cuentas/index.php';
