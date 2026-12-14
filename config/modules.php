<?php

return [

    /* INICIO */
    'dashboard' => [
        'nombre' => 'Dashboard',
        'icono' => '🏠',
        'url' => '/dashboard.php',
        'grupo' => 'inicio',
        'permiso' => 'dashboard',
        'dashboard' => false,
        'accion_rapida' => false,
        'menu' => true,
        'color' => 'slate'
    ],

    /* PERSONAS */
    'alumnos' => [
        'nombre' => 'Alumnos',
        'icono' => '👨‍🎓',
        'url' => '/alumnos.php',
        'grupo' => 'personas',
        'permiso' => 'alumnos',
        'dashboard' => true,
        'accion_rapida' => true,
        'menu' => true,
        'color' => 'blue'
    ],
    'apoderados' => [
        'nombre' => 'Apoderados',
        'icono' => '👨‍👩‍👧',
        'url' => '/apoderados.php',
        'grupo' => 'personas',
        'permiso' => 'apoderados',
        'dashboard' => false,
        'accion_rapida' => false,
        'menu' => true,
        'color' => 'blue'
    ],
    'personal' => [
        'nombre' => 'Personal',
        'icono' => '👥',
        'url' => '/personal.php',
        'grupo' => 'personas',
        'permiso' => 'personal',
        'dashboard' => true,
        'accion_rapida' => true,
        'menu' => true,
        'color' => 'blue'
    ],

    /* GESTIÓN ACADÉMICA */
    'clases' => [
        'nombre' => 'Clases',
        'icono' => '🎵',
        'url' => '/clases.php',
        'grupo' => 'academico',
        'permiso' => 'clases',
        'dashboard' => true,
        'accion_rapida' => true,
        'menu' => true,
        'color' => 'green'
    ],
    'calendario' => [
        'nombre' => 'Calendario por salas',
        'icono' => '📅',
        'url' => '/clases.php?calendario=1',
        'grupo' => 'academico',
        'permiso' => 'clases',
        'dashboard' => false,
        'accion_rapida' => false,
        'menu' => true,
        'color' => 'green'
    ],
    'agenda_salas' => [
        'nombre' => 'Agenda por salas',
        'icono' => '🏫',
        'url' => '/clases.php?sala_agenda=1',
        'grupo' => 'academico',
        'permiso' => 'clases',
        'dashboard' => false,
        'accion_rapida' => false,
        'menu' => true,
        'color' => 'green'
    ],
    'horario_profesor' => [
        'nombre' => 'Horario por profesor',
        'icono' => '🧑‍🏫',
        'url' => '/clases.php?horario_profesor=1',
        'grupo' => 'academico',
        'permiso' => 'clases',
        'dashboard' => false,
        'accion_rapida' => false,
        'menu' => true,
        'color' => 'green'
    ],
    'profesores' => [
        'nombre' => 'Profesores',
        'icono' => '👨‍🏫',
        'url' => '/profesores.php',
        'grupo' => 'academico',
        'permiso' => 'profesores',
        'dashboard' => true,
        'accion_rapida' => true,
        'menu' => true,
        'color' => 'green'
    ],
    'salas' => [
        'nombre' => 'Salas',
        'icono' => '🚪',
        'url' => '/salas.php',
        'grupo' => 'academico',
        'permiso' => 'salas',
        'dashboard' => false,
        'accion_rapida' => false,
        'menu' => true,
        'color' => 'green'
    ],
    'especialidades' => [
        'nombre' => 'Especialidades',
        'icono' => '🎸',
        'url' => '/especialidades.php',
        'grupo' => 'academico',
        'permiso' => 'especialidades',
        'dashboard' => false,
        'accion_rapida' => false,
        'menu' => true,
        'color' => 'green'
    ],
    'dias_clases' => [
        'nombre' => 'Días de clases',
        'icono' => '📆',
        'url' => '/dias_clases.php',
        'grupo' => 'academico',
        'permiso' => 'clases',
        'dashboard' => false,
        'accion_rapida' => false,
        'menu' => true,
        'color' => 'green'
    ],

    /* COMERCIAL */
    'promociones' => [
        'nombre' => 'Centro de promociones',
        'icono' => '🎁',
        'url' => '/promociones.php',
        'grupo' => 'comercial',
        'permiso' => 'promociones',
        'dashboard' => true,
        'accion_rapida' => true,
        'menu' => true,
        'color' => 'pink'
    ],
    'cursos' => [
        'nombre' => 'Cursos públicos',
        'icono' => '🎓',
        'url' => '/cursos_publicos_admin.php',
        'grupo' => 'comercial',
        'permiso' => 'cursos',
        'dashboard' => true,
        'accion_rapida' => true,
        'menu' => true,
        'color' => 'pink'
    ],
    'eventos' => [
        'nombre' => 'Eventos',
        'icono' => '🎭',
        'url' => '/eventos_publicos_admin.php',
        'grupo' => 'comercial',
        'permiso' => 'eventos',
        'dashboard' => true,
        'accion_rapida' => true,
        'menu' => true,
        'color' => 'pink'
    ],
    'ver_sitio' => [
        'nombre' => 'Ver sitio web',
        'icono' => '🌍',
        'url' => '/index.php',
        'grupo' => 'comercial',
        'permiso' => 'eventos',
        'dashboard' => false,
        'accion_rapida' => false,
        'menu' => true,
        'color' => 'pink',
        'nueva_pestana' => true
    ],

    /* FINANZAS */
    'cuentas' => [
        'nombre' => 'Cuentas y pagos',
        'icono' => '💳',
        'url' => '/cuentas.php',
        'grupo' => 'finanzas',
        'permiso' => 'cuentas',
        'dashboard' => true,
        'accion_rapida' => true,
        'menu' => true,
        'color' => 'amber'
    ],
    'matriculas' => [
        'nombre' => 'Matrículas',
        'icono' => '🎓',
        'url' => '/matriculas.php',
        'grupo' => 'finanzas',
        'permiso' => 'matriculas',
        'dashboard' => false,
        'accion_rapida' => true,
        'menu' => true,
        'color' => 'amber'
    ],
    'tesoreria' => [
        'nombre' => 'Tesorería',
        'icono' => '💰',
        'url' => '/tesoreria.php',
        'grupo' => 'finanzas',
        'permiso' => 'tesoreria',
        'dashboard' => true,
        'accion_rapida' => false,
        'menu' => true,
        'color' => 'amber'
    ],
    'cierres_mensuales' => [
        'nombre' => 'Cierre mensual',
        'icono' => '📅',
        'url' => '/cierres_mensuales.php',
        'grupo' => 'finanzas',
        'permiso' => 'cierres',
        'dashboard' => true,
        'accion_rapida' => false,
        'menu' => true,
        'color' => 'amber'
    ],
    'morosos' => [
        'nombre' => 'Morosos',
        'icono' => '🚨',
        'url' => '/morosos.php',
        'grupo' => 'finanzas',
        'permiso' => 'morosos',
        'dashboard' => true,
        'accion_rapida' => false,
        'menu' => true,
        'color' => 'red'
    ],
    'gastos' => [
        'nombre' => 'Gastos',
        'icono' => '🧾',
        'url' => '/gastos.php',
        'grupo' => 'finanzas',
        'permiso' => 'gastos',
        'dashboard' => false,
        'accion_rapida' => true,
        'menu' => true,
        'color' => 'amber'
    ],
    'precios' => [
        'nombre' => 'Precios',
        'icono' => '🏷️',
        'url' => '/precios.php',
        'grupo' => 'finanzas',
        'permiso' => 'precios',
        'dashboard' => false,
        'accion_rapida' => false,
        'menu' => true,
        'color' => 'amber'
    ],
    'reportes' => [
        'nombre' => 'Reportes',
        'icono' => '📊',
        'url' => '/reportes.php',
        'grupo' => 'finanzas',
        'permiso' => 'reportes',
        'dashboard' => false,
        'accion_rapida' => false,
        'menu' => true,
        'color' => 'amber'
    ],

    /* REMUNERACIONES */
    'remuneraciones' => [
        'nombre' => 'Cierres mensuales',
        'icono' => '💼',
        'url' => '/cierres_profesores.php',
        'grupo' => 'remuneraciones',
        'permiso' => 'remuneraciones',
        'dashboard' => true,
        'accion_rapida' => false,
        'menu' => true,
        'color' => 'purple'
    ],
    'horas_profesores' => [
        'nombre' => 'Horas profesores',
        'icono' => '⏱️',
        'url' => '/horas_profesores.php',
        'grupo' => 'remuneraciones',
        'permiso' => 'remuneraciones',
        'dashboard' => false,
        'accion_rapida' => false,
        'menu' => true,
        'color' => 'purple'
    ],
    'configuracion_remuneraciones' => [
        'nombre' => 'Configuración remuneraciones',
        'icono' => '⚙️',
        'url' => '/configuracion_remuneraciones.php',
        'grupo' => 'remuneraciones',
        'permiso' => 'remuneraciones',
        'dashboard' => false,
        'accion_rapida' => false,
        'menu' => true,
        'color' => 'purple'
    ],

    /* ORGANIZACIÓN */
    'tareas' => [
        'nombre' => 'Centro de tareas',
        'icono' => '📝',
        'url' => '/tareas.php',
        'grupo' => 'organizacion',
        'permiso' => 'tareas',
        'dashboard' => true,
        'accion_rapida' => true,
        'menu' => true,
        'color' => 'cyan'
    ],

    /* CONFIGURACIÓN */
    'afp' => [
        'nombre' => 'AFP',
        'icono' => '🏦',
        'url' => '/afp.php',
        'grupo' => 'configuracion',
        'permiso' => 'afp',
        'dashboard' => false,
        'accion_rapida' => false,
        'menu' => true,
        'color' => 'purple'
    ],
    'categorias_gastos' => [
        'nombre' => 'Categorías de gastos',
        'icono' => '📁',
        'url' => '/categorias_gastos.php',
        'grupo' => 'configuracion',
        'permiso' => 'gastos',
        'dashboard' => false,
        'accion_rapida' => false,
        'menu' => true,
        'color' => 'slate'
    ],
    'usuarios' => [
        'nombre' => 'Usuarios',
        'icono' => '👤',
        'url' => '/usuarios.php',
        'grupo' => 'configuracion',
        'permiso' => 'usuarios',
        'dashboard' => false,
        'accion_rapida' => false,
        'menu' => true,
        'color' => 'slate'
    ],

];
