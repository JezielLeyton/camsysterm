<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/auth.php';
requireLogin();
require_once __DIR__ . '/../app/controllers/PagoController.php';

$db = (new Database())->getConnection();
$controller = new PagoController($db);

/* =========================
   RECIBO PDF
========================= */

$reciboId = getInt('recibo');

if ($reciboId) {

    require_once __DIR__ . '/../vendor/autoload.php';

    $pago = $controller->find($reciboId);

    if (!$pago) {
        die("Pago no encontrado");
    }

    $apoderado = $controller->apoderadoPrincipal($pago['alumno_id']);

    ob_start();
    require_once __DIR__ . '/../app/views/pagos/recibo_pdf.php';
    $html = ob_get_clean();

    $dompdf = new Dompdf\Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('letter', 'portrait');
    $dompdf->render();

    $nombreArchivo = "recibo_pago_" . $pago['id'] . ".pdf";
    $dompdf->stream($nombreArchivo, ["Attachment" => false]);
    exit;
}

/* =========================
   PAGAR
========================= */

if (post('pagar') !== null) {

    $controller->pagar($_POST);

    redirect('cuentas.php');
}
