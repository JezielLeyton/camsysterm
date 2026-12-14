<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/permisos.php';
require_once __DIR__ . '/../app/controllers/CursoPublicoController.php';

requireLogin();
requirePermiso('cursos');

$controller = new CursoPublicoController($db);
$error = null;

/* CREAR CURSO */
if (post('crear_curso') !== null) {
    try {
        $titulo = trim($_POST['titulo'] ?? '');

        if ($titulo === '') {
            throw new RuntimeException('El título del curso es obligatorio.');
        }

        if (empty($_POST['especialidad_id'])) {
            throw new RuntimeException('Debes seleccionar una especialidad.');
        }

        $_POST['imagen'] = $controller->guardarImagen(
            $_FILES['imagen_archivo'] ?? [],
            $titulo
        );

        $cursoId = $controller->store($_POST);

        redirect('cursos_publicos_admin.php?editar=' . $cursoId);
    } catch (Throwable $e) {
        $error = $e->getMessage();
        $curso = $_POST;
        $especialidades = $controller->listarEspecialidades();

        require __DIR__
            . '/../app/views/cursos_publicos/crear.php';

        exit;
    }
}

/* ACTUALIZAR CURSO */
if (post('actualizar_curso') !== null) {
    $cursoId = postInt('id');
    $cursoActual = $controller->find($cursoId);

    if (!$cursoActual) {
        die('Curso público no encontrado.');
    }

    try {
        $titulo = trim($_POST['titulo'] ?? '');

        if ($titulo === '') {
            throw new RuntimeException('El título del curso es obligatorio.');
        }

        if (empty($_POST['especialidad_id'])) {
            throw new RuntimeException('Debes seleccionar una especialidad.');
        }

        $_POST['imagen'] = $controller->guardarImagen(
            $_FILES['imagen_archivo'] ?? [],
            $titulo,
            $cursoActual['imagen'] ?? null
        );

        $controller->update($_POST);

        redirect(
            'cursos_publicos_admin.php?editar='
            . $cursoId
            . '&guardado=1'
        );
    } catch (Throwable $e) {
        $error = $e->getMessage();
        $curso = array_merge($cursoActual, $_POST);
        $curso['modalidades'] = $cursoActual['modalidades'] ?? [];
        $especialidades = $controller->listarEspecialidades();
        $precios = $controller->listarPrecios();

        require __DIR__
            . '/../app/views/cursos_publicos/editar.php';

        exit;
    }
}

/* AGREGAR MODALIDAD */
if (post('agregar_modalidad') !== null) {
    $cursoId = postInt('curso_id');

    try {
        $controller->agregarModalidad($_POST);

        redirect(
            'cursos_publicos_admin.php?editar='
            . $cursoId
            . '&modalidad_guardada=1'
        );
    } catch (PDOException $e) {
        $mensaje = $e->getCode() === '23000'
            ? 'Esa modalidad y frecuencia ya están registradas.'
            : 'No fue posible guardar la modalidad.';

        redirect(
            'cursos_publicos_admin.php?editar='
            . $cursoId
            . '&error_modalidad='
            . urlencode($mensaje)
        );
    }
}

/* ACTUALIZAR MODALIDAD */
if (post('actualizar_modalidad') !== null) {
    $cursoId = postInt('curso_id');

    try {
        $controller->actualizarModalidad($_POST);

        redirect(
            'cursos_publicos_admin.php?editar='
            . $cursoId
            . '&modalidad_guardada=1'
        );
    } catch (PDOException $e) {
        $mensaje = $e->getCode() === '23000'
            ? 'Esa modalidad y frecuencia ya están registradas.'
            : 'No fue posible actualizar la modalidad.';

        redirect(
            'cursos_publicos_admin.php?editar='
            . $cursoId
            . '&error_modalidad='
            . urlencode($mensaje)
        );
    }
}

/* ELIMINAR MODALIDAD */
if (post('eliminar_modalidad') !== null) {
    $cursoId = postInt('curso_id');
    $modalidadId = postInt('modalidad_id');

    $controller->eliminarModalidad(
        $modalidadId,
        $cursoId
    );

    redirect('cursos_publicos_admin.php?editar=' . $cursoId);
}

/* ELIMINAR CURSO */
if (post('eliminar_curso') !== null) {
    $controller->delete(postInt('id'));
    redirect('cursos_publicos_admin.php');
}

/* VISTA CREAR */
if (get('crear') !== null) {
    $curso = [
        'especialidad_id' => '',
        'titulo' => '',
        'descripcion' => '',
        'promocion' => 0,
        'matricula_gratis' => 0,
        'matricula_valor' => 35000,
        'activo' => 1,
        'orden' => 0,
    ];

    $especialidades = $controller->listarEspecialidades();

    require __DIR__
        . '/../app/views/cursos_publicos/crear.php';

    exit;
}

/* VISTA EDITAR */
$editarId = getInt('editar');

if ($editarId) {
    $curso = $controller->find($editarId);

    if (!$curso) {
        die('Curso público no encontrado.');
    }

    $especialidades = $controller->listarEspecialidades();
    $precios = $controller->listarPrecios();

    require __DIR__
        . '/../app/views/cursos_publicos/editar.php';

    exit;
}

/* LISTADO */
$cursos = $controller->index();

require __DIR__
    . '/../app/views/cursos_publicos/listar.php';
