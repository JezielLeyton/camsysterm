<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<?= pageHeader(
    titulo: 'Nuevo Alumno',
    icono: '🎓',
    subtitulo: 'Registro de un nuevo alumno',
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
                    name: 'crear',
                    value: 1
                ),

                input(
                    name: 'rut',
                    label: 'RUT',
                    required: true
                ),

                input(
                    name: 'nombre',
                    label: 'Nombre',
                    required: true
                ),

                input(
                    name: 'email',
                    label: 'Email',
                    type: 'email'
                ),

                input(
                    name: 'telefono',
                    label: 'Teléfono'
                ),

                input(
                    name: 'direccion',
                    label: 'Dirección'
                ),

                input(
                    name: 'fecha_inicio',
                    label: 'Fecha de inicio',
                    type: 'date',
                    required: true
                ),

                input(
                    name: 'descuento',
                    label: 'Descuento ($)',
                    type: 'number',
                    value: 0
                ),

                select(
                    name: 'matricula_pagada',
                    label: 'Estado de matrícula',
                    options: [
                        0 => 'Debe matrícula',
                        1 => 'Matrícula pagada'
                    ]
                )

            ],

            buttons: [

                btnGuardar(),

                btnCancelar('/alumnos.php')

            ]

        )

    ) ?>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>