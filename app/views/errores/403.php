<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel acceso-denegado">

    <div class="acceso-denegado__icono">
        🔒
    </div>

    <h1>Acceso restringido</h1>

    <p>
        Tu cuenta no tiene permisos para acceder a este módulo.
    </p>

    <a class="btn" href="/dashboard.php">
        Volver al Dashboard
    </a>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>