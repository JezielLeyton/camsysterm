<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/auth.php';
requireLogin();
require_once __DIR__ . '/../config/permisos.php';

requireRol([
    'administrador',
    'contador'
]);
require_once __DIR__ . '/../app/controllers/ReporteController.php';

$db = (new Database())->getConnection();
$controller = new ReporteController($db);

$mes = getString('mes', date('Y-m'));

$ingresos = $controller->ingresosPorMes($mes);
$gastos = $controller->gastosPorMes($mes);
$saldo = $ingresos - $gastos;

$ingresosMetodo = $controller->ingresosPorMetodo($mes);
$gastosCategoria = $controller->gastosPorCategoria($mes);
$ultimosPagos = $controller->ultimosPagos($mes);
$ultimosGastos = $controller->ultimosGastos($mes);

require_once __DIR__ . '/../app/views/reportes/index.php';
