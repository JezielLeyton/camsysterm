<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/auth.php';
requireLogin();
require_once __DIR__ . '/../config/permisos.php';

requireRol([
    'administrador',
    'secretaria'
]);
require_once __DIR__ . '/../app/controllers/AlumnoController.php';

$controller = new AlumnoController($db);

/* =========================
   CREATE FORM
========================= */
if (get('crear') !== null) {
    require_once __DIR__ . '/../app/views/alumnos/create.php';
    exit;
}

/* =========================
   EDIT FORM
========================= */
$editarId = getInt('editar');

if ($editarId) {

    $alumno = $controller->find($editarId);

    if (!$alumno) {
        redirect('/alumnos.php');
    }

    // Datos necesarios para la vista
    $apoderados = $controller->getApoderados($editarId);
    $todosApoderados = $controller->getAllApoderados();
    $clases = $controller->clasesDelAlumno($editarId);

    require_once __DIR__ . '/../app/views/alumnos/edit.php';
    exit;
}

/* =========================
   GUARDAR NUEVO
========================= */
if (post('crear') !== null) {
    $controller->store($_POST);
    redirect('/alumnos.php');
}

/* =========================
   ACTUALIZAR
========================= */
if (post('actualizar') !== null) {
    $controller->update($_POST);
    redirect('/alumnos.php');
}

/* =========================
   ELIMINAR
========================= */
$eliminarId = getInt('eliminar');

if ($eliminarId) {
    $controller->delete($eliminarId);
    redirect('/alumnos.php');
}

/* =========================
   ASIGNAR APODERADO
========================= */
if (post('asignar_apoderado') !== null) {

    $alumnoId = postInt('alumno_id');
    $apoderadoId = postInt('apoderado_id');
    $principal = postInt('principal', 0);

    if ($alumnoId && $apoderadoId) {
        $controller->asignarApoderado($alumnoId, $apoderadoId, $principal);
    }

    redirect('/alumnos.php?editar=' . $alumnoId);
}

/* =========================
   ELIMINAR RELACIÓN
========================= */
$quitarApoderadoId = getInt('quitar_apoderado');

if ($quitarApoderadoId) {

    $alumnoId = getInt('alumno');

    if ($alumnoId) {
        $controller->eliminarApoderado($alumnoId, $quitarApoderadoId);
    }

    redirect('/alumnos.php?editar=' . $alumnoId);
}

/* =========================
   VER DETALLE
========================= */
$verId = getInt('ver');

if ($verId) {

    $data = $controller->getDetalle($verId);

    $alumno = $data['alumno'];
    $clases = $data['clases'];
    $cuentas = $data['cuentas'];
    $pagos = $data['pagos'];
    $apoderados = $data['apoderados'];

    $suspensiones = $controller->suspensionesDelAlumno($verId);
    $suspensionActiva = $controller->suspensionActiva($verId);

    require_once __DIR__ . '/../app/views/alumnos/show.php';
    exit;
}

/* =========================
   CONTRATO PDF
========================= */
$contratoId = getInt('contrato');

if ($contratoId) {

    require_once __DIR__ . '/../vendor/autoload.php';

    $data = $controller->getDetalle($contratoId);

    $alumno = $data['alumno'];
    $apoderados = $data['apoderados'];
    $clases = $data['clases'];

    ob_start();
    require_once __DIR__ . '/../app/views/alumnos/contrato_pdf.php';
    $html = ob_get_clean();

    $dompdf = new Dompdf\Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('letter', 'portrait');
    $dompdf->render();

    $nombreArchivo = "contrato_" . $alumno['nombre'] . ".pdf";
    $dompdf->stream($nombreArchivo, ["Attachment" => false]);
    exit;
}

/* =========================
   ESTADO DE CUENTA HTML
========================= */
$estadoCuentaId = getInt('estado_cuenta');

if ($estadoCuentaId) {

    $anio = getInt('anio', (int) date('Y'));

    $data = $controller->estadoCuenta($estadoCuentaId, $anio);

    $alumno = $data['alumno'];
    $cuentas = $data['cuentas'];
    $anio = $data['anio'];
    $total_cargado = $data['total_cargado'];
    $total_pagado = $data['total_pagado'];
    $saldo_total = $data['saldo_total'];

    require_once __DIR__ . '/../app/views/alumnos/estado_cuenta.php';
    exit;
}

/* =========================
   CREAR SUSPENSIÓN
========================= */
if (post('crear_suspension') !== null) {

    $controller->crearSuspension($_POST);

    $alumnoId = postInt('alumno_id');

    redirect('/alumnos.php?ver=' . $alumnoId);
}

/* =========================
   ELIMINAR SUSPENSIÓN
========================= */
$eliminarSuspensionId = getInt('eliminar_suspension');

if ($eliminarSuspensionId) {

    $alumnoId = getInt('alumno');

    if ($alumnoId) {
        $controller->eliminarSuspension($eliminarSuspensionId, $alumnoId);
    }

    redirect('/alumnos.php?ver=' . $alumnoId);
}

/* =========================
   ESTADO DE CUENTA PDF
========================= */
$estadoCuentaPdfId = getInt('estado_cuenta_pdf');

if ($estadoCuentaPdfId) {

    require_once __DIR__ . '/../vendor/autoload.php';

    $anio = getInt('anio', (int) date('Y'));

    $data = $controller->estadoCuenta($estadoCuentaPdfId, $anio);

    $alumno = $data['alumno'];
    $cuentas = $data['cuentas'];
    $anio = $data['anio'];
    $total_cargado = $data['total_cargado'];
    $total_pagado = $data['total_pagado'];
    $saldo_total = $data['saldo_total'];

    ob_start();
    require_once __DIR__ . '/../app/views/alumnos/estado_cuenta_pdf.php';
    $html = ob_get_clean();

    $dompdf = new Dompdf\Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('letter', 'portrait');
    $dompdf->render();

    $nombreArchivo = "estado_cuenta_" . $alumno['nombre'] . "_" . $anio . ".pdf";
    $dompdf->stream($nombreArchivo, ["Attachment" => false]);
    exit;
}

/* =========================
   LISTAR
========================= */
$pagina = getInt('pagina', 1);
$porPagina = 20;
$busqueda = trim(get('buscar', ''));

if ($pagina < 1) {
    $pagina = 1;
}

$alumnos = $controller->index(
    $pagina,
    $porPagina,
    $busqueda
);

$totalRegistros = $controller->totalAlumnos($busqueda);
$totalPaginas = ceil($totalRegistros / $porPagina);

require_once __DIR__ . '/../app/views/alumnos/index.php';
