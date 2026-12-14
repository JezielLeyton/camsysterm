<?php

require_once __DIR__ . '/../core/ACL.php';

function acl(): ACL
{
    static $instancia = null;

    if ($instancia === null) {
        $instancia = new ACL();
    }

    return $instancia;
}

function usuarioRol(): ?string
{
    return acl()->rolActual();
}

function esAdmin(): bool
{
    return acl()->esAdministrador();
}

function tieneRol(string|array $roles): bool
{
    if (is_string($roles)) {
        $roles = [$roles];
    }

    return in_array(usuarioRol(), $roles, true);
}

function requireRol(string|array $roles): void
{
    if (tieneRol($roles)) {
        return;
    }

    http_response_code(403);

    require __DIR__ . '/../app/views/errores/403.php';

    exit;
}

function tienePermiso(string $permiso): bool
{
    return acl()->tienePermiso($permiso);
}

function requirePermiso(string $permiso): void
{
    acl()->exigirPermiso($permiso);
}
