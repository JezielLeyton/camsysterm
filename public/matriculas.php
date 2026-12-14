<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/auth.php';

requireLogin();

require_once __DIR__ . '/../config/permisos.php';

requireRol([
    'administrador',
    'secretaria'
]);

require_once __DIR__
    . '/../app/controllers/MatriculaController.php';

$controller = new MatriculaController($db);

/* =========================================
   GENERAR MATRÍCULA INDIVIDUAL
========================================= */

if (post('generar') !== null) {
    $alumnoId = postInt('alumno_id');

    if ($alumnoId) {
        try {
            $generada = $controller->generarMatricula(
                $alumnoId
            );

            redirect(
                'matriculas.php?'
                . ($generada
                    ? 'generada=1'
                    : 'existente=1')
            );
        } catch (Throwable $e) {
            redirect(
                'matriculas.php?error='
                . urlencode($e->getMessage())
            );
        }
    }

    redirect('matriculas.php');
}

/* =========================================
   GENERAR MATRÍCULAS MASIVAMENTE
========================================= */

if (post('generar_masivo') !== null) {
    try {
        $resultado =
            $controller->generarMatriculasMasivo();

        $query = http_build_query([
            'masivo' => 1,
            'generadas' =>
                $resultado['generadas'],
            'omitidas' =>
                $resultado['omitidas'],
            'errores' =>
                $resultado['total_errores'],
        ]);

        redirect(
            'matriculas.php?' . $query
        );
    } catch (Throwable $e) {
        redirect(
            'matriculas.php?error='
            . urlencode($e->getMessage())
        );
    }
}

/* =========================================
   LISTADO
========================================= */

$alumnos = $controller->alumnosPendientes();

require_once __DIR__
    . '/../app/views/matriculas/index.php';
