<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/permisos.php';

requireLogin();

requireRol([
    'administrador',
    'secretaria'
]);

require_once __DIR__ . '/../app/controllers/ClaseController.php';

$controller = new ClaseController($db);

/* =========================
AJAX PROFESORES POR ESPECIALIDAD
========================= */

$especialidadIdAjax = getInt('especialidad_id');

if (get('ajax_profesores') !== null && $especialidadIdAjax) {

    $profesores = $controller->profesoresPorEspecialidad(
        $especialidadIdAjax
    );

    header('Content-Type: application/json; charset=utf-8');

    echo json_encode($profesores);

    exit;
}

/* =========================
AJAX CLASES POR SALA
========================= */

$salaHorarioId = getInt('sala_horario');

if ($salaHorarioId) {

    try {
        $clases = $controller->clasesPorSala($salaHorarioId);

        header('Content-Type: application/json; charset=utf-8');

        echo json_encode($clases ?: []);

        exit;
    } catch (Throwable $e) {
        http_response_code(500);

        header('Content-Type: application/json; charset=utf-8');

        echo json_encode([
            'error' => true,
            'msg' => $e->getMessage()
        ]);

        exit;
    }
}

/* =========================
ACCIONES DE ALUMNOS
========================= */

if (post('asignar_alumno') !== null) {

    $claseId = postInt('clase_id');
    $alumnoId = postInt('alumno_id');

    if ($claseId && $alumnoId) {
        $controller->asignarAlumno(
            $claseId,
            $alumnoId
        );
    }

    redirect('clases.php?editar=' . $claseId);
}

$quitarAlumnoId = getInt('quitar_alumno');

if ($quitarAlumnoId) {

    $claseId = getInt('clase');

    if ($claseId) {
        $controller->quitarAlumno(
            $claseId,
            $quitarAlumnoId
        );
    }

    redirect('clases.php?editar=' . $claseId);
}

/* =========================
CRUD
========================= */

if (post('crear') !== null) {

    $controller->store($_POST);

    redirect('clases.php');
}

if (post('actualizar') !== null) {

    $controller->update($_POST);

    redirect('clases.php');
}

$eliminarId = getInt('eliminar');

if ($eliminarId) {

    $controller->delete($eliminarId);

    redirect('clases.php');
}

/* =========================
PDF HORARIO DEL PROFESOR
========================= */

if (get('horario_profesor_pdf') !== null) {

    $profesorId = getInt('profesor_id');

    if (!$profesorId) {
        die('Debe seleccionar un profesor.');
    }

    $profesor = $controller->profesor($profesorId);

    if (!$profesor) {
        die('Profesor no encontrado.');
    }

    $clasesProfesor = $controller->clasesPorProfesor(
        $profesorId
    );

    $resumenProfesor = $controller->resumenProfesor(
        $profesorId
    );

    $especialidadesProfesor = $controller
        ->especialidadesPorProfesor($profesorId)
        ->fetchAll(PDO::FETCH_ASSOC);

    require_once __DIR__ . '/../vendor/autoload.php';

    /*
     * La misma vista se utiliza para web y PDF.
     */
    $modo = 'pdf';

    ob_start();

    require __DIR__
        . '/../app/views/clases/horario_profesor.php';

    $contenidoVista = ob_get_clean();

    /*
     * Cargar el CSS del horario.
     */
    $rutaCss = __DIR__ . '/css/styles_horario_profesor.css';

    $cssPdf = file_exists($rutaCss)
        ? file_get_contents($rutaCss)
        : '';

    /*
     * HTML completo para Dompdf.
     */
    $html = '
        <!DOCTYPE html>
        <html lang="es">

        <head>
            <meta charset="UTF-8">

            <style>
                ' . $cssPdf . '

                @page {
                    size: letter portrait;
                    margin: 18px;
                }

                body {
                    margin: 0;
                    background: #ffffff;
                    font-family: DejaVu Sans, sans-serif;
                    font-size: 8px;
                    color: #0f172a;
                }

                .horario-profesor-page {
                    width: 100%;
                    padding: 0;
                }

                .horario-documento {
                    width: 100%;
                    max-width: none;
                    margin: 0;
                    padding: 0;
                    border-radius: 0;
                    box-shadow: none;
                }

                .horario-documento__encabezado {
                    display: table;
                    width: 100%;
                    padding-bottom: 10px;
                    border-bottom: 2px solid #0f172a;
                }

                .horario-logo,
                .horario-titulo {
                    display: table-cell;
                    vertical-align: middle;
                }

                .horario-logo {
                    width: 90px;
                }

                .horario-logo img {
                    width: 75px;
                }

                .horario-titulo {
                    padding-right: 90px;
                    text-align: center;
                }

                .horario-titulo h1 {
                    font-size: 20px;
                }

                .horario-titulo h2 {
                    font-size: 14px;
                }

                .horario-titulo p {
                    font-size: 8px;
                }

                .profesor-ficha {
                    display: table;
                    width: 100%;
                    margin: 10px 0;
                    padding: 8px;
                    border-collapse: collapse;
                }

                .profesor-datos,
                .profesor-especialidades,
                .profesor-resumen {
                    display: table-cell;
                    width: 33.33%;
                    padding: 5px;
                    vertical-align: top;
                }

                .profesor-resumen div {
                    display: inline-block;
                    width: 43%;
                    padding: 5px;
                }

                .horario-tabla-contenedor {
                    overflow: visible;
                }

                .horario-tabla {
                    width: 100%;
                    min-width: 0;
                    margin: 0;
                    table-layout: fixed;
                    border-collapse: collapse;
                    box-shadow: none;
                    font-size: 6px;
                }

                .horario-tabla th,
                .horario-tabla td {
                    padding: 2px;
                    border: 1px solid #94a3b8;
                    font-size: 6px;
                }

                .horario-columna-hora {
                    width: 38px;
                }

                .horario-tabla tbody td {
                    height: 31px;
                }

                .horario-clase {
                    margin-bottom: 1px;
                    padding: 2px;
                    border-left-width: 2px;
                    line-height: 1.1;
                }

                .horario-clase strong,
                .horario-clase span,
                .horario-clase small {
                    font-size: 5.5px;
                }

                .horario-observaciones {
                    margin-top: 10px;
                }

                .linea-observacion {
                    height: 14px;
                }

                .horario-firmas {
                    display: table;
                    width: 100%;
                    margin-top: 32px;
                }

                .horario-firmas div {
                    display: table-cell;
                    width: 50%;
                    padding: 0 30px;
                }

                .horario-documento__footer {
                    margin-top: 12px;
                    font-size: 7px;
                }

                .no-print {
                    display: none !important;
                }
            </style>

        </head>

        <body>
            ' . $contenidoVista . '
        </body>

        </html>
    ';

    $dompdf = new Dompdf\Dompdf([
        'isRemoteEnabled' => true,
        'isHtml5ParserEnabled' => true
    ]);

    $dompdf->loadHtml($html, 'UTF-8');

    $dompdf->setPaper('letter', 'portrait');

    $dompdf->render();

    $nombreSeguro = preg_replace(
        '/[^a-zA-Z0-9_-]+/',
        '_',
        $profesor['nombre']
    );

    $nombreArchivo =
        'horario_profesor_' .
        $nombreSeguro .
        '.pdf';

    $dompdf->stream(
        $nombreArchivo,
        [
            'Attachment' => false
        ]
    );

    exit;
}

/* =========================
VISTA HORARIO POR PROFESOR
========================= */

if (get('horario_profesor') !== null) {

    $profesores = $controller
        ->listarProfesores()
        ->fetchAll(PDO::FETCH_ASSOC);

    $profesorId = getInt('profesor_id');

    $profesor = null;
    $clasesProfesor = [];
    $resumenProfesor = [
        'clases' => 0,
        'horas' => 0
    ];
    $especialidadesProfesor = [];

    if ($profesorId) {

        $profesor = $controller->profesor(
            $profesorId
        );

        if (!$profesor) {
            die('Profesor no encontrado.');
        }

        $clasesProfesor = $controller
            ->clasesPorProfesor($profesorId);

        $resumenProfesor = $controller
            ->resumenProfesor($profesorId);

        $especialidadesProfesor = $controller
            ->especialidadesPorProfesor($profesorId)
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    require_once __DIR__
        . '/../app/views/clases/horario_profesor.php';

    exit;
}

/* =========================
FORMULARIO CREAR
========================= */

if (get('crear') !== null) {

    $especialidades = $controller
        ->listarEspecialidades();

    $salas = $controller
        ->listarSalas();

    $dias = $controller
        ->listarDiasActivos();

    require_once __DIR__
        . '/../app/views/clases/create.php';

    exit;
}

/* =========================
FORMULARIO EDITAR
========================= */

$editarId = getInt('editar');

if ($editarId) {

    $clase = $controller->find($editarId);

    if (!$clase) {
        die('Clase no encontrada.');
    }

    $profesores = $controller
        ->listarProfesores();

    $salas = $controller
        ->listarSalas();

    $especialidades = $controller
        ->listarEspecialidades();

    $dias = $controller
        ->listarDiasActivos();

    require_once __DIR__
        . '/../app/views/clases/edit.php';

    exit;
}

/* =========================
AGENDA POR SALAS
========================= */

if (get('sala_agenda') !== null) {

    $salas = $controller->listarSalas();

    require_once __DIR__
        . '/../app/views/clases/salas_agenda.php';

    exit;
}

/* =========================
CALENDARIO POR SALA
========================= */

if (get('calendario') !== null) {

    $salas = $controller->listarSalas();

    require_once __DIR__
        . '/../app/views/clases/calendario.php';

    exit;
}

/* =========================
LISTADO
========================= */

$pagina = getInt('pagina', 1);
$porPagina = 20;

if ($pagina < 1) {
    $pagina = 1;
}

$profesorIdFiltro = getInt(
    'profesor_id',
    null
);

$especialidadIdFiltro = getInt(
    'especialidad_id',
    null
);

$clases = $controller->index(
    $pagina,
    $porPagina,
    $profesorIdFiltro,
    $especialidadIdFiltro
);

$totalRegistros = $controller->totalClases(
    $profesorIdFiltro,
    $especialidadIdFiltro
);

$totalPaginas = (int) ceil(
    $totalRegistros / $porPagina
);

$profesoresFiltro = $controller
    ->listarProfesores()
    ->fetchAll(PDO::FETCH_ASSOC);

if ($profesorIdFiltro) {

    $especialidadesFiltro = $controller
        ->especialidadesPorProfesor(
            $profesorIdFiltro
        )
        ->fetchAll(PDO::FETCH_ASSOC);
} else {

    $especialidadesFiltro = $controller
        ->listarEspecialidades()
        ->fetchAll(PDO::FETCH_ASSOC);
}

require_once __DIR__
    . '/../app/views/clases/index.php';
