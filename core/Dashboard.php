<?php

require_once __DIR__ . '/ModuleManager.php';
require_once __DIR__ . '/ACL.php';

class Dashboard
{
    private ModuleManager $moduleManager;
    private ACL $acl;

    public function __construct(
        ?ModuleManager $moduleManager = null,
        ?ACL $acl = null
    ) {
        $this->moduleManager = $moduleManager ?? new ModuleManager();
        $this->acl = $acl ?? new ACL();
    }

    /**
     * Módulos permitidos que deben aparecer como tarjetas.
     */
    public function modulos(): array
    {
        $resultado = [];

        foreach ($this->moduleManager->dashboardModules() as $clave => $modulo) {
            $permiso = $modulo['permiso'] ?? $clave;

            if (!$this->acl->tienePermiso($permiso)) {
                continue;
            }

            $resultado[$clave] = $modulo;
        }

        return $resultado;
    }

    /**
     * Acciones rápidas disponibles según permisos.
     */
    public function accionesRapidas(): array
    {
        $resultado = [];

        foreach ($this->moduleManager->quickActions() as $clave => $modulo) {
            $permiso = $modulo['permiso'] ?? $clave;

            if (!$this->acl->tienePermiso($permiso)) {
                continue;
            }

            $resultado[$clave] = $modulo;
        }

        return $resultado;
    }

    /**
     * Módulos del dashboard agrupados.
     */
    public function agrupados(): array
    {
        $grupos = [];

        foreach ($this->modulos() as $clave => $modulo) {
            $grupo = $modulo['grupo'] ?? 'otros';

            $grupos[$grupo][$clave] = $modulo;
        }

        return $grupos;
    }
}
