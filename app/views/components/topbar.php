<header class="topbar">

    <button
        class="sidebar-toggle"
        id="sidebarToggle"
        type="button"
        aria-label="Abrir o cerrar menú"
        aria-expanded="true">
        ☰
    </button>

    <div class="topbar-title">

        <h2>
            Bienvenido, <?= e($_SESSION['usuario_nombre']) ?>
        </h2>

        <p>
            <?= date('d-m-Y') ?>
        </p>

    </div>

    <div class="topbar-right">

        <?php
        require __DIR__ . '/notification_dropdown.php';
        ?>

        <?php
        require __DIR__ . '/user_menu.php';
        ?>

    </div>

</header>