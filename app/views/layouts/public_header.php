<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$auth = !empty($_SESSION['usuario_id']);

if (!isset($promocionActiva)) {
    $promocionActiva = false;

    if (isset($db)) {
        require_once __DIR__ . '/../../controllers/PublicController.php';

        $headerPublicController = new PublicController($db);
        $promocionActiva = $headerPublicController->promocionActiva();
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escuela CAM</title>

    <link rel="stylesheet" href="/css/public.css">
</head>

<body>

    <header class="public-header">

        <div class="public-header__overlay">

            <div class="contenedor public-header__top">

                <div class="public-brand">

                    <a href="/index.php">
                        <img src="/img/logo_cam.jpg" alt="Escuela CAM">
                    </a>

                    <div class="public-brand__texto">

                        <h1>Centro de Aprendizaje Musical</h1>

                        <p>Escuela de Música</p>

                    </div>

                </div>

                <button
                    class="menu-toggle"
                    id="menuToggle"
                    type="button"
                    aria-label="Abrir menú de navegación"
                    aria-controls="publicNav"
                    aria-expanded="false">
                    ☰
                </button>

                <nav class="public-nav" id="publicNav">

                    <a href="/index.php">Inicio</a>

                    <a href="/nosotros.php">Nosotros</a>

                    <a href="/cursos_publicos.php">Cursos</a>

                    <a href="/contacto.php">Contacto</a>

                    <?php if ($auth): ?>

                        <a href="/dashboard.php">Administración</a>

                        <a href="/logout.php">Logout</a>

                    <?php else: ?>

                        <a href="/login.php">Intranet</a>

                    <?php endif; ?>

                </nav>

            </div>

        </div>

    </header>

    <?php if ($promocionActiva): ?>

        <section class="public-promo-bar" aria-label="Promoción vigente">

            <div class="contenedor public-promo-bar__content">

                <div class="public-promo-bar__message">

                    <span class="public-promo-bar__badge">
                        🔥 Oferta limitada
                    </span>

                    <span class="public-promo-bar__name">
                        <?= e($promocionActiva['nombre']) ?>
                    </span>

                    <span class="public-promo-bar__separator">•</span>

                    <span class="public-promo-bar__details">

                        <?= number_format(
                            (float) $promocionActiva['porcentaje_descuento'],
                            0,
                            ',',
                            '.'
                        ) ?>% de descuento durante

                        <?= (int) $promocionActiva['meses_duracion'] ?> meses

                        <?php if (!empty($promocionActiva['fecha_fin'])): ?>

                            · Hasta el

                            <?= date(
                                'd/m/Y',
                                strtotime($promocionActiva['fecha_fin'])
                            ) ?>

                        <?php endif; ?>

                    </span>

                </div>

                <a class="public-promo-bar__link" href="/cursos_publicos.php">
                    Ver oferta →
                </a>

            </div>

        </section>

    <?php endif; ?>

    <section class="hero">

        <div class="hero__overlay">

            <div class="contenedor hero__contenido">

                <h2>Descubre tu talento musical</h2>

                <p>
                    Clases de música para niños, jóvenes y adultos.
                    Aprende con profesores especializados en un ambiente
                    cercano y profesional.
                </p>

            </div>

        </div>

    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btn = document.getElementById('menuToggle');
            const nav = document.getElementById('publicNav');

            if (btn && nav) {
                btn.addEventListener('click', function() {
                    const abierto = nav.classList.toggle('public-nav--open');
                    btn.setAttribute('aria-expanded', abierto ? 'true' : 'false');
                });
            }
        });
    </script>
