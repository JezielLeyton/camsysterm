<?php

class ACL
{
    private array $roles;
    private ?string $rol;

    public function __construct(?string $rol = null)
    {
        $this->roles = require __DIR__ . '/../config/acl.php';

        $this->rol = $rol ?? ($_SESSION['usuario_rol'] ?? null);
    }

    public function rolActual(): ?string
    {
        return $this->rol;
    }

    public function permisos(): array
    {
        if (!$this->rol) {
            return [];
        }

        return $this->roles[$this->rol] ?? [];
    }

    public function tienePermiso(string $permiso): bool
    {
        $permisos = $this->permisos();

        if (in_array('*', $permisos, true)) {
            return true;
        }

        return in_array($permiso, $permisos, true);
    }

    public function tieneAlgunPermiso(array $permisos): bool
    {
        foreach ($permisos as $permiso) {
            if ($this->tienePermiso($permiso)) {
                return true;
            }
        }

        return false;
    }

    public function tieneTodosLosPermisos(array $permisos): bool
    {
        foreach ($permisos as $permiso) {
            if (!$this->tienePermiso($permiso)) {
                return false;
            }
        }

        return true;
    }

    public function esAdministrador(): bool
    {
        return $this->rol === 'administrador';
    }

    public function exigirPermiso(string $permiso): void
    {
        if ($this->tienePermiso($permiso)) {
            return;
        }

        http_response_code(403);

        $rutaVista = __DIR__ . '/../app/views/errores/403.php';

        if (file_exists($rutaVista)) {
            require $rutaVista;
        } else {
            echo '<h1>Acceso restringido</h1>';
            echo '<p>No tienes permiso para acceder a este módulo.</p>';
        }

        exit;
    }
}
