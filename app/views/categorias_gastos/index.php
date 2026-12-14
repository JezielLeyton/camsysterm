<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<?php

$filas = [];

while ($categoria = $categorias->fetch(PDO::FETCH_ASSOC)) {

    $acciones = '';

    $acciones .= btnEditar(
        'categorias_gastos.php?editar=' . (int)$categoria['id']
    );

    $acciones .= ' | ';

    if ((int)$categoria['activo'] === 1) {

        $acciones .= btnDesactivar(
            'categorias_gastos.php?desactivar=' . (int)$categoria['id'],
            '¿Desactivar esta categoría?'
        );
    } else {

        $acciones .= btnActivar(
            'categorias_gastos.php?activar=' . (int)$categoria['id'],
            '¿Activar esta categoría?'
        );
    }

    if ((int)$categoria['total_gastos'] === 0) {

        $acciones .= ' | ';

        $acciones .= btnEliminar(
            'categorias_gastos.php?eliminar=' . (int)$categoria['id'],
            '¿Eliminar definitivamente esta categoría?'
        );
    }

    $filas[] = [

        '<strong>'
            . e($categoria['icono'])
            . ' '
            . e($categoria['nombre'])
            . '</strong>',

        colorChip($categoria['color'])
            . ' '
            . e($categoria['color']),

        badgeEstado((int)$categoria['activo']),

        badgeCantidad(
            (int)$categoria['total_gastos'],
            'gasto'
        ),

        $acciones

    ];
}

?>

<div class="panel">

    <?= pageHeader(
        titulo: 'Categorías de Gastos',
        icono: '📂',
        acciones: [
            btnNuevo(
                'Nueva Categoría',
                'categorias_gastos.php?crear=1'
            )
        ]
    ) ?>

    <?= table(

        columnas: [

            'Categoría',

            'Color',

            'Estado',

            'Gastos asociados',

            'Acciones'

        ],

        filas: $filas

    ) ?>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>