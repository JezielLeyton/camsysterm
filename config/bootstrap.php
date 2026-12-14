<?php

require_once __DIR__ . '/database.php';

/*
|--------------------------------------------------------------------------
| Helpers globales
|--------------------------------------------------------------------------
*/

require_once __DIR__ . '/../core/helpers.php';

/*
|--------------------------------------------------------------------------
| Helpers aplicación
|--------------------------------------------------------------------------
*/

require_once __DIR__ . '/../app/helpers/security.php';
require_once __DIR__ . '/../app/helpers/request.php';

$db = (new Database())->getConnection();
