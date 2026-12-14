<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<?php

$idAlumno = (int) $alumno['id'];

/*
|--------------------------------------------------------------------------
| Opciones de años
|--------------------------------------------------------------------------
*/

$opcionesAnios = [];

for ($y = (int) date('Y'); $y >= 2020; $y--) {
    $opcionesAnios[$y] = (string) $y;
}

/*
|--------------------------------------------------------------------------
| Formulario de filtro
|--------------------------------------------------------------------------
*/

$filtroAnio = form(
    action: '/alumnos.php',
    method: 'GET',

    body: [
        hidden(
            name: 'estado_cuenta',
            value: $idAlumno
        ),

        select(
            name: 'anio',
            label: 'Año',
            options: $opcionesAnios,
            selected: $anio,
            required: true
        )
    ],

    buttons: [
        btnGuardar('Ver')
    ]
);

/*
|--------------------------------------------------------------------------
| Datos del alumno
|--------------------------------------------------------------------------
*/

$datosAlumno = detailList(
    items: [
        'Nombre' => e($alumno['nombre']),
        'RUT' => e($alumno['rut']),
        'Email' => e($alumno['email'] ?: 'No registrado'),
        'Teléfono' => e($alumno['telefono'] ?: 'No registrado'),
        'Fecha de inicio' => e($alumno['fecha_inicio'] ?: 'No definida')
    ],
    columns: 2
);

/*
|--------------------------------------------------------------------------
| Tabla de cuentas
|--------------------------------------------------------------------------
*/

$filasCuentas = [];

foreach ($cuentas as $cuenta) {

    $saldo = (int) $cuenta['monto_total']
        - (int) $cuenta['monto_pagado'];

    $ajuste = '-';

    if (!empty($cuenta['ajustada'])) {
        $ajuste = '⚠️ Sí';

        if (!empty($cuenta['motivo_ajuste'])) {
            $ajuste .= '<br><small>'
                . e($cuenta['motivo_ajuste'])
                . '</small>';
        }
    }

    $filasCuentas[] = [
        e($cuenta['periodo']),
        e(ucfirst($cuenta['concepto'])),
        money($cuenta['monto_total']),
        money($cuenta['monto_pagado']),
        money($saldo),

        '<span class="estado estado-'
            . e($cuenta['estado'])
            . '">'
            . e(ucfirst($cuenta['estado']))
            . '</span>',

        $ajuste
    ];
}

$tablaCuentas = table(
    columnas: [
        'Periodo',
        'Concepto',
        'Total',
        'Pagado',
        'Saldo',
        'Estado',
        'Ajuste'
    ],
    filas: $filasCuentas,
    empty: 'Este alumno no tiene cuentas registradas.',
    caption: 'Estado de cuenta del año ' . (int) $anio
);

?>

<?= pageHeader(
    titulo: 'Estado de Cuenta',
    icono: '💳',
    subtitulo: $alumno['nombre'],
    acciones: [
        btnVolver('/alumnos.php?ver=' . $idAlumno)
    ]
) ?>

<div class="panel">

    <?= card(
        contenido: $filtroAnio,
        titulo: 'Consultar período',
        icono: '📅'
    ) ?>

    <?= card(
        contenido: $datosAlumno,
        titulo: 'Datos del alumno',
        icono: '👤'
    ) ?>

    <?= summaryCards([
        'Total cargado' => money($total_cargado),
        'Total pagado' => money($total_pagado),
        'Saldo pendiente' => money($saldo_total)
    ]) ?>

    <?= section(
        contenido: $tablaCuentas,
        titulo: 'Mensualidades',
        icono: '💰'
    ) ?>

    <?= actions([
        '<a
            class="btn-pdf"
            href="/alumnos.php?estado_cuenta_pdf='
            . $idAlumno
            . '&anio='
            . (int) $anio
            . '"
            target="_blank"
            rel="noopener noreferrer"
        >
            📄 Descargar PDF
        </a>',

        btnVer(
            '/alumnos.php?ver=' . $idAlumno,
            'Volver a ficha'
        ),

        btnVolver('/alumnos.php')
    ]) ?>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>