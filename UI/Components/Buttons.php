<?php

if (!function_exists('boton')) {

    function boton(
        string $texto,
        string $url,
        string $clase = 'btn',
        ?string $confirmacion = null,
        ?string $icono = null
    ): string {
        $atributosConfirmacion = '';

        if ($confirmacion !== null) {
            $atributosConfirmacion = sprintf(
                ' data-confirm="%s"',
                e($confirmacion)
            );
        }

        $contenido = '';

        if ($icono !== null) {
            $contenido .= e($icono) . ' ';
        }

        $contenido .= e($texto);

        return '
            <a
                class="' . e($clase) . '"
                href="' . e($url) . '"'
            . $atributosConfirmacion .
            '>
                ' . $contenido . '
            </a>
        ';
    }
}

if (!function_exists('btnEditar')) {

    function btnEditar(string $url): string
    {
        return boton(
            texto: 'Editar',
            url: $url,
            clase: 'btn-secondary',
            icono: '✏️'
        );
    }
}

if (!function_exists('btnActivar')) {

    function btnActivar(
        string $url,
        string $mensaje = '¿Activar este registro?'
    ): string {
        return boton(
            texto: 'Activar',
            url: $url,
            clase: 'btn',
            confirmacion: $mensaje,
            icono: '✅'
        );
    }
}

if (!function_exists('btnDesactivar')) {

    function btnDesactivar(
        string $url,
        string $mensaje = '¿Desactivar este registro?'
    ): string {
        return boton(
            texto: 'Desactivar',
            url: $url,
            clase: 'btn-danger',
            confirmacion: $mensaje,
            icono: '⛔'
        );
    }
}

if (!function_exists('btnEliminar')) {

    function btnEliminar(
        string $url,
        string $mensaje = '¿Eliminar este registro?'
    ): string {
        return boton(
            texto: 'Eliminar',
            url: $url,
            clase: 'btn-danger',
            confirmacion: $mensaje,
            icono: '🗑️'
        );
    }
}

if (!function_exists('btnNuevo')) {

    function btnNuevo(
        string $texto,
        string $url
    ): string {
        return boton(
            texto: $texto,
            url: $url,
            icono: '➕'
        );
    }
}

if (!function_exists('btnGuardar')) {

    function btnGuardar(
        string $texto = 'Guardar'
    ): string {
        return '
            <button class="btn" type="submit">
                💾 ' . e($texto) . '
            </button>
        ';
    }
}

if (!function_exists('btnCancelar')) {

    function btnCancelar(
        string $url,
        string $texto = 'Cancelar'
    ): string {
        return boton(
            texto: $texto,
            url: $url,
            clase: 'btn-secondary',
            icono: '✖️'
        );
    }
}

if (!function_exists('btnVolver')) {

    function btnVolver(
        string $url,
        string $texto = 'Volver'
    ): string {
        return boton(
            texto: $texto,
            url: $url,
            clase: 'btn-secondary',
            icono: '←'
        );
    }
}
if (!function_exists('btnVer')) {

    function btnVer(string $url): string
    {
        return boton(
            texto: 'Ver',
            url: $url,
            clase: 'btn-info',
            icono: '👁'
        );
    }
}
