<?php

class ModuleManager
{
    private array $modules;

    public function __construct()
    {
        $this->modules = require __DIR__ . '/../config/modules.php';
    }

    /*
    |--------------------------------------------------------------------------
    | Todos los módulos
    |--------------------------------------------------------------------------
    */

    public function all(): array
    {
        return $this->modules;
    }

    /*
    |--------------------------------------------------------------------------
    | Buscar módulo
    |--------------------------------------------------------------------------
    */

    public function get(string $key): ?array
    {
        return $this->modules[$key] ?? null;
    }

    /*
    |--------------------------------------------------------------------------
    | Existe módulo
    |--------------------------------------------------------------------------
    */

    public function exists(string $key): bool
    {
        return isset($this->modules[$key]);
    }

    /*
    |--------------------------------------------------------------------------
    | Agrupar módulos
    |--------------------------------------------------------------------------
    */

    public function grouped(): array
    {
        $groups = [];

        foreach ($this->modules as $key => $module) {

            $grupo = $module['grupo'];

            $groups[$grupo][$key] = $module;
        }

        return $groups;
    }

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    public function dashboardModules(): array
    {
        return array_filter(
            $this->modules,
            fn($m) => $m['dashboard']
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Acciones rápidas
    |--------------------------------------------------------------------------
    */

    public function quickActions(): array
    {
        return array_filter(
            $this->modules,
            fn($m) => $m['accion_rapida']
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Menú
    |--------------------------------------------------------------------------
    */

    public function menuModules(): array
    {
        return array_filter(
            $this->modules,
            fn($m) => $m['menu']
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Grupo
    |--------------------------------------------------------------------------
    */

    public function byGroup(string $group): array
    {
        return array_filter(
            $this->modules,
            fn($m) => $m['grupo'] === $group
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Color
    |--------------------------------------------------------------------------
    */

    public function color(string $key): string
    {
        return $this->modules[$key]['color'] ?? 'gray';
    }

    /*
    |--------------------------------------------------------------------------
    | Icono
    |--------------------------------------------------------------------------
    */

    public function icon(string $key): string
    {
        return $this->modules[$key]['icono'] ?? '📁';
    }

    /*
    |--------------------------------------------------------------------------
    | URL
    |--------------------------------------------------------------------------
    */

    public function url(string $key): string
    {
        return $this->modules[$key]['url'] ?? '#';
    }

    /*
    |--------------------------------------------------------------------------
    | Nombre
    |--------------------------------------------------------------------------
    */

    public function name(string $key): string
    {
        return $this->modules[$key]['nombre'] ?? $key;
    }
}
