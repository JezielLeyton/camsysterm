<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<?= pageHeader(
    titulo: 'Editar Alumno',
    icono: '✏️',
    subtitulo: 'Modificar información del alumno',
    acciones: [
        btnVolver('/alumnos.php')
    ]
) ?>

<div class="panel">

    <?= card(
        titulo: 'Datos del alumno',
        icono: '👤',

        contenido: form(
            action: '/alumnos.php',

            body: [
                hidden(
                    name: 'id',
                    value: $alumno['id']
                ),

                hidden(
                    name: 'actualizar',
                    value: 1
                ),

                input(
                    name: 'rut',
                    label: 'RUT',
                    value: $alumno['rut'],
                    required: true
                ),

                input(
                    name: 'nombre',
                    label: 'Nombre',
                    value: $alumno['nombre'],
                    required: true
                ),

                input(
                    name: 'email',
                    label: 'Email',
                    type: 'email',
                    value: $alumno['email']
                ),

                input(
                    name: 'telefono',
                    label: 'Teléfono',
                    value: $alumno['telefono']
                ),

                input(
                    name: 'direccion',
                    label: 'Dirección',
                    value: $alumno['direccion']
                ),

                input(
                    name: 'fecha_inicio',
                    label: 'Fecha de inicio',
                    type: 'date',
                    value: $alumno['fecha_inicio'],
                    required: true
                ),

                input(
                    name: 'descuento',
                    label: 'Descuento ($)',
                    type: 'number',
                    value: $alumno['descuento']
                ),

                select(
                    name: 'matricula_pagada',
                    label: 'Estado de matrícula',
                    options: [
                        0 => 'Debe matrícula',
                        1 => 'Matrícula pagada'
                    ],
                    selected: $alumno['matricula_pagada']
                )
            ],

            buttons: [
                btnGuardar('Guardar cambios'),
                btnCancelar('/alumnos.php')
            ]
        )
    ) ?>


    <?= section('Apoderados del alumno') ?>

    <?php

    $filasApoderados = [];

    foreach ($apoderados as $apoderado) {
        $filasApoderados[] = [
            e($apoderado['nombre']),
            e($apoderado['rut']),

            actions([
                btnEliminar(
                    url: '/alumnos.php?alumno='
                        . (int) $alumno['id']
                        . '&quitar_apoderado='
                        . (int) $apoderado['id'],

                    mensaje: '¿Quitar este apoderado del alumno?'
                )
            ])
        ];
    }

    echo table(
        columnas: [
            'Nombre',
            'RUT',
            'Acción'
        ],
        filas: $filasApoderados,
        empty: 'No hay apoderados asignados.',
        caption: 'Apoderados asignados al alumno'
    );

    ?>


    <?= section('Asignar apoderado') ?>

    <?php

    $opcionesApoderados = [
        '' => 'Seleccione un apoderado'
    ];

    foreach ($todosApoderados as $apoderado) {
        $opcionesApoderados[$apoderado['id']] =
            $apoderado['nombre'] . ' (' . $apoderado['rut'] . ')';
    }

    ?>

    <?= card(
        titulo: 'Nuevo apoderado',
        icono: '👥',

        contenido: form(
            action: '/alumnos.php',

            body: [
                hidden(
                    name: 'asignar_apoderado',
                    value: 1
                ),

                hidden(
                    name: 'alumno_id',
                    value: $alumno['id']
                ),

                select(
                    name: 'apoderado_id',
                    label: 'Apoderado',
                    options: $opcionesApoderados,
                    selected: '',
                    required: true
                ),

                '
                <div class="form-group">
                    <label class="form-label" for="principal">
                        <input
                            type="checkbox"
                            id="principal"
                            name="principal"
                            value="1"
                        >
                        Apoderado principal
                    </label>
                </div>
                '
            ],

            buttons: [
                btnGuardar('Asignar')
            ]
        )
    ) ?>


    <?= section('Clases inscritas') ?>

    <?php

    $filasClases = [];

    foreach ($clases as $clase) {
        $filasClases[] = [
            e($clase['dia_semana']),
            e($clase['hora_inicio']) . ' - ' . e($clase['hora_fin']),
            e($clase['tipo']),
            e($clase['profesor']),
            e($clase['sala']),
            e($clase['especialidad'] ?? 'Sin especialidad')
        ];
    }

    echo table(
        columnas: [
            'Día',
            'Horario',
            'Tipo',
            'Profesor',
            'Sala',
            'Especialidad'
        ],
        filas: $filasClases,
        empty: 'El alumno no tiene clases asignadas.',
        caption: 'Clases inscritas por el alumno'
    );

    ?>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>