<?php

require_once __DIR__ . '/ModuleManager.php';
require_once __DIR__ . '/ACL.php';

class Menu
{
    private ModuleManager $moduleManager;
    private ACL $acl;

    private array $grupos = [
        'inicio' => [
            'nombre' => null,
            'icono' => null,
            'orden' => 0,
        ],

        'personas' => [
            'nombre' => 'Personas',
            'icono' => '👥',
            'orden' => 10,
        ],

        'academico' => [
            'nombre' => 'Gestión académica',
            'icono' => '🎓',
            'orden' => 20,
        ],

        'finanzas' => [
            'nombre' => 'Finanzas',
            'icono' => '💰',
            'orden' => 30,
        ],

        'remuneraciones' => [
            'nombre' => 'Remuneraciones',
            'icono' => '💼',
            'orden' => 40,
        ],

        'web' => [
            'nombre' => 'Sitio web',
            'icono' => '🌐',
            'orden' => 50,
        ],

        'organizacion' => [
            'nombre' => 'Organización',
            'icono' => '📝',
            'orden' => 60,
        ],

        'configuracion' => [
            'nombre' => 'Configuración',
            'icono' => '⚙️',
            'orden' => 70,
        ],
    ];

    public function __construct(
        ?ModuleManager $moduleManager = null,
        ?ACL $acl = null
    ) {
        $this->moduleManager = $moduleManager ?? new ModuleManager();
        $this->acl = $acl ?? new ACL();
    }

    /**
     * Devuelve los módulos visibles para el usuario actual.
     */
    public function modulosPermitidos(): array
    {
        $permitidos = [];

        foreach ($this->moduleManager->menuModules() as $clave => $modulo) {
            $permiso = $modulo['permiso'] ?? $clave;

            if (!$this->acl->tienePermiso($permiso)) {
                continue;
            }

            $permitidos[$clave] = $modulo;
        }

        return $permitidos;
    }

    /**
     * Devuelve el menú agrupado y ordenado.
     */
    public function agrupado(): array
    {
        $resultado = [];

        foreach ($this->modulosPermitidos() as $clave => $modulo) {
            $grupo = $modulo['grupo'] ?? 'otros';

            if (!isset($resultado[$grupo])) {
                $resultado[$grupo] = [
                    'nombre' => $this->grupos[$grupo]['nombre']
                        ?? ucfirst($grupo),

                    'icono' => $this->grupos[$grupo]['icono']
                        ?? '📁',

                    'orden' => $this->grupos[$grupo]['orden']
                        ?? 999,

                    'modulos' => [],
                ];
            }

            $resultado[$grupo]['modulos'][$clave] = $modulo;
        }

        uasort(
            $resultado,
            fn(array $a, array $b): int =>
            $a['orden'] <=> $b['orden']
        );

        return $resultado;
    }

    /**
     * Comprueba si un enlace corresponde a la página actual.
     */
    public function estaActivo(array $modulo): bool
    {
        $urlModulo = $modulo['url'] ?? '';

        if ($urlModulo === '') {
            return false;
        }

        $rutaActual = parse_url(
            $_SERVER['REQUEST_URI'] ?? '',
            PHP_URL_PATH
        );

        $rutaModulo = parse_url(
            $urlModulo,
            PHP_URL_PATH
        );

        if ($rutaActual !== $rutaModulo) {
            return false;
        }

        $consultaModulo = [];

        parse_str(
            parse_url($urlModulo, PHP_URL_QUERY) ?? '',
            $consultaModulo
        );

        /*
     * El módulo tiene parámetros específicos.
     * Ejemplo: clases.php?calendario=1
     */
        if (!empty($consultaModulo)) {
            foreach ($consultaModulo as $clave => $valor) {
                if (
                    !isset($_GET[$clave])
                    || (string) $_GET[$clave] !== (string) $valor
                ) {
                    return false;
                }
            }

            return true;
        }

        /*
     * Si la URL no tiene parámetros, revisamos si existe
     * otro módulo registrado con la misma página y con
     * parámetros que coincidan con la URL actual.
     */
        foreach ($this->moduleManager->menuModules() as $otroModulo) {
            $otraUrl = $otroModulo['url'] ?? '';

            $otraRuta = parse_url(
                $otraUrl,
                PHP_URL_PATH
            );

            if ($otraRuta !== $rutaActual) {
                continue;
            }

            $otraConsulta = [];

            parse_str(
                parse_url($otraUrl, PHP_URL_QUERY) ?? '',
                $otraConsulta
            );

            if (empty($otraConsulta)) {
                continue;
            }

            $coincide = true;

            foreach ($otraConsulta as $clave => $valor) {
                if (
                    !isset($_GET[$clave])
                    || (string) $_GET[$clave] !== (string) $valor
                ) {
                    $coincide = false;
                    break;
                }
            }

            if ($coincide) {
                return false;
            }
        }

        return true;
    }

    public function render(): void
    {
        foreach ($this->agrupado() as $grupo) {
            if (!empty($grupo['nombre'])) {
?>
                <div class="sidebar-section">

                    <span class="sidebar-section__title">
                        <?= htmlspecialchars(
                            $grupo['icono'] . ' ' . $grupo['nombre'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </span>
                <?php
            }

            foreach ($grupo['modulos'] as $modulo) {
                $activo = $this->estaActivo($modulo)
                    ? 'active'
                    : '';
                ?>

                    <a
                        href="<?= htmlspecialchars(
                                    $modulo['url'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"
                        class="<?= $activo ?>">

                        <span class="nav-icon">
                            <?= htmlspecialchars(
                                $modulo['icono'] ?? '📁',
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </span>

                        <span class="nav-text">
                            <?= htmlspecialchars(
                                $modulo['nombre'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </span>

                    </a>

                <?php
            }

            if (!empty($grupo['nombre'])) {
                ?>
                </div>
<?php
            }
        }
    }
}
