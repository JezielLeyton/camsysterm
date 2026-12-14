<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/auth.php';
requireLogin();
require_once __DIR__ . '/../config/permisos.php';

requireRol([
    'administrador',
    'contador'
]);
require_once __DIR__ . '/../app/controllers/CierreProfesorController.php';

$controller = new CierreProfesorController($db);

$id = getInt('id');

if (!$id) {
    die("Cierre no válido");
}

/* =========================
ACCIONES
========================= */

if (post('guardar_boleta') !== null) {

    $controller->guardarBoleta($_POST);

    redirect("cierre_profesor.php?id=" . $id);
}

if (post('registrar_pago') !== null) {

    $controller->registrarPago($_POST);

    redirect("cierre_profesor.php?id=" . $id);
}

/* =========================
OBTENER DATOS
========================= */

$cierre = $controller->detalle($id);

if (!$cierre) {
    die("Cierre no encontrado");
}

$horas = $controller->horas($id);

$historial = $controller->historial($id);

/* =========================
PDF
========================= */

if (get('liquidacion_pdf') !== null) {

    require_once __DIR__ . '/../vendor/autoload.php';

    ob_start();
    require_once __DIR__ . '/../app/views/cierres_profesores/liquidacion_sueldo_pdf.php';
    $html = ob_get_clean();

    $dompdf = new Dompdf\Dompdf();

    $dompdf->loadHtml($html);

    $dompdf->setPaper('letter', 'portrait');

    $dompdf->render();

    $dompdf->stream(
        'Liquidacion_' . $cierre['codigo'] . '.pdf',
        ['Attachment' => false]
    );

    exit;
}
if (get('resumen_boleta_pdf') !== null) {

    require_once __DIR__ . '/../vendor/autoload.php';

    ob_start();
    require_once __DIR__ . '/../app/views/cierres_profesores/resumen_boleta_pdf.php';
    $html = ob_get_clean();

    $dompdf = new Dompdf\Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('letter', 'portrait');
    $dompdf->render();

    $dompdf->stream(
        'Resumen_Boleta_' . $cierre['codigo'] . '.pdf',
        ['Attachment' => false]
    );

    exit;
}
if (get('resumen_boleta_pdf') !== null) {

    require_once __DIR__ . '/../vendor/autoload.php';

    ob_start();
    require_once __DIR__ . '/../app/views/cierres_profesores/resumen_boleta_pdf.php';
    $html = ob_get_clean();

    $dompdf = new Dompdf\Dompdf();

    $dompdf->loadHtml($html);

    $dompdf->setPaper('letter', 'portrait');

    $dompdf->render();

    $dompdf->stream(
        'Resumen_Boleta_' . $cierre['codigo'] . '.pdf',
        ['Attachment' => false]
    );

    exit;
}

/* =========================
VISTA
========================= */

require_once __DIR__ . '/../app/views/cierres_profesores/detalle.php';
