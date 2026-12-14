<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<?= pageHeader(
    titulo: 'Alumnos',
    icono: '🎓',
    subtitulo: 'Administración de alumnos',
    acciones: [
        btnNuevo(
            texto: 'Nuevo Alumno',
            url: '/alumnos.php?crear'
        )
    ]
) ?>

<div class="panel">

    <?= toolbar(
        izquierda: searchBox(
            action: '/alumnos.php',
            name: 'buscar',
            value: $busqueda ?? '',
            placeholder: 'Escribe un nombre...',
            label: 'Buscar alumno'
        )
    ) ?>

    <?php

    $columnas = [
        'ID',
        'RUT',
        'Nombre',
        'Email',
        'Teléfono',
        'Dirección',
        'Inicio',
        'Descuento',
        'Matrícula',
        'Acciones'
    ];

    $filas = [];

    while ($row = $alumnos->fetch(PDO::FETCH_ASSOC)) {

        $filas[] = [
            (int) $row['id'],
            e($row['rut']),
            e($row['nombre']),
            e($row['email']),
            e($row['telefono']),
            e($row['direccion']),
            e($row['fecha_inicio'] ?: 'No definida'),
            money($row['descuento']),

            badgeEstado(
                (bool) $row['matricula_pagada'],
                'Pagada',
                'Pendiente'
            ),

            actions([
                btnVer(
                    '/alumnos.php?ver=' . (int) $row['id']
                ),

                btnEditar(
                    '/alumnos.php?editar=' . (int) $row['id']
                ),

                btnEliminar(
                    '/alumnos.php?eliminar=' . (int) $row['id'],
                    '¿Eliminar este alumno?'
                )
            ])
        ];
    }

    ?>

    <?= table(
        columnas: $columnas,
        filas: $filas,
        empty: 'No se encontraron alumnos.',
        caption: 'Listado de alumnos'
    ) ?>

    <?php

    $baseUrl = '/alumnos.php';

    if (!empty($busqueda)) {
        $baseUrl .= '?buscar=' . urlencode($busqueda) . '&';
    } else {
        $baseUrl .= '?';
    }

    require __DIR__ . '/../components/paginacion.php';

    ?>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>