<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/auth.php';

requireLogin();

require_once __DIR__ . '/../config/permisos.php';

requireRol([
    'administrador',
    'contador'
]);

require_once __DIR__ . '/../app/controllers/CategoriaGastoController.php';
require_once __DIR__ . '/../core/helpers.php';
$controller = new CategoriaGastoController($db);

/*
|--------------------------------------------------------------------------
| Crear
|--------------------------------------------------------------------------
*/

if (post('crear') !== null) {

    $controller->store($_POST);

    redirect('categorias_gastos.php');
}

/*
|--------------------------------------------------------------------------
| Actualizar
|--------------------------------------------------------------------------
*/

if (post('actualizar') !== null) {

    $controller->update($_POST);

    redirect('categorias_gastos.php');
}

/*
|--------------------------------------------------------------------------
| Activar
|--------------------------------------------------------------------------
*/

$activar = getInt('activar');

if ($activar) {

    $controller->activar($activar);

    redirect('categorias_gastos.php');
}

/*
|--------------------------------------------------------------------------
| Desactivar
|--------------------------------------------------------------------------
*/

$desactivar = getInt('desactivar');

if ($desactivar) {

    $controller->desactivar($desactivar);

    redirect('categorias_gastos.php');
}

/*
|--------------------------------------------------------------------------
| Eliminar
|--------------------------------------------------------------------------
*/

$eliminar = getInt('eliminar');

if ($eliminar) {

    $controller->delete($eliminar);

    redirect('categorias_gastos.php');
}

/*
|--------------------------------------------------------------------------
| Crear Vista
|--------------------------------------------------------------------------
*/

if (get('crear') !== null) {

    require_once __DIR__ . '/../app/views/categorias_gastos/create.php';

    exit;
}

/*
|--------------------------------------------------------------------------
| Editar Vista
|--------------------------------------------------------------------------
*/

$editar = getInt('editar');

if ($editar) {

    $categoria = $controller->find($editar);

    if (!$categoria) {
        die('Categoría no encontrada');
    }

    require_once __DIR__ . '/../app/views/categorias_gastos/edit.php';

    exit;
}

/*
|--------------------------------------------------------------------------
| Listado
|--------------------------------------------------------------------------
*/

$categorias = $controller->index();

require_once __DIR__ . '/../app/views/categorias_gastos/index.php';
