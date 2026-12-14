<?php

require_once __DIR__ . '/../../../config/permisos.php';
require_once __DIR__ . '/../../../core/Menu.php';
require_once __DIR__ . '/../../../core/NotificationCenter.php';

$menuSistema = new Menu();
$rolActual = usuarioRol();

$notificationCenter = new NotificationCenter($db);

$totalNotificaciones = $notificationCenter->contador();
$ultimasNotificaciones = $notificationCenter->ultimas(8);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1">

    <title>CAM System | Escuela CAM</title>

    <link
        rel="stylesheet"
        href="/css/styles_dashboard.css">
    <link rel="stylesheet" href="/css/components.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

    <div class="dashboard-layout">

        <?php
        require __DIR__ . '/../components/sidebar.php';
        ?>

        <main class="main-panel">

            <?php
            require __DIR__ . '/../components/topbar.php';
            ?>