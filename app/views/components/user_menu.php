<div class="topbar-user">

    <div class="user-avatar">
        👤
    </div>

    <div class="user-info">

        <strong>
            <?= e($_SESSION['usuario_nombre']) ?>
        </strong>

        <small>
            @<?= e($_SESSION['usuario_usuario']) ?>
            · <?= e(ucfirst($rolActual ?? '')) ?>
        </small>

    </div>

    <div class="topbar-user-actions">

        <a
            class="btn-secondary"
            href="/mi_cuenta.php">
            ⚙️ Mi cuenta
        </a>

        <a
            class="btn-secondary logout-btn"
            href="/logout.php">
            🚪 Salir
        </a>

    </div>

</div>