<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../app/controllers/PublicController.php';

$publicController = new PublicController($db);
$cursos = $publicController->cursosPublicos();

require_once __DIR__ . '/../app/views/layouts/public_header.php';
?>

<main class="contenedor public-cursos">
    <header class="public-cursos__encabezado">
        <h1>Nuestros cursos</h1>
        <p>Conoce las modalidades disponibles y elige la alternativa que mejor se adapte a tus objetivos.</p>
    </header>

    <?php if (empty($cursos)): ?>
        <section class="public-estado-vacio">
            <p>Actualmente no hay cursos publicados.</p>
        </section>
    <?php else: ?>
        <section class="public-cursos-grid">
            <?php foreach ($cursos as $curso): ?>
                <article class="public-curso-card" id="curso-<?= (int) $curso['id'] ?>">
                    <?php if (!empty($curso['imagen'])): ?>
                        <div class="public-curso-card__imagen">
                            <img
                                src="/img/cursos/<?= e($curso['imagen']) ?>"
                                alt="<?= e($curso['titulo']) ?>"
                                loading="lazy">
                        </div>
                    <?php endif; ?>

                    <div class="public-curso-card__contenido">
                        <span class="public-curso-card__especialidad"><?= e($curso['especialidad']) ?></span>
                        <h2><?= e($curso['titulo']) ?></h2>

                        <?php if (!empty($curso['descripcion'])): ?>
                            <p><?= e($curso['descripcion']) ?></p>
                        <?php endif; ?>

                        <div class="public-promo-modalidades">
                            <h3>Modalidades disponibles</h3>

                            <?php if (empty($curso['modalidades'])): ?>
                                <p>Modalidades por confirmar.</p>
                            <?php else: ?>
                                <?php foreach ($curso['modalidades'] as $modalidad): ?>
                                    <?php
                                    $frecuencia = (int) $modalidad['frecuencia'];
                                    $textoClases = $frecuencia === 1
                                        ? '1 clase por semana'
                                        : $frecuencia . ' clases por semana';
                                    $esIndividual = $modalidad['tipo'] === 'individual';
                                    $tienePromocion = !empty($modalidad['oferta_id'])
                                        && $modalidad['precio_promocional'] !== null;
                                    ?>

                                    <div class="public-modalidad-item">
                                        <div class="public-modalidad-info">
                                            <strong><?= $esIndividual ? '🎵 Individual' : '👥 Grupal' ?></strong>
                                            <span><?= e($textoClases) ?></span>
                                        </div>

                                        <?php if ($modalidad['precio'] !== null): ?>
                                            <?php if ($tienePromocion): ?>
                                                <div class="public-precio-oferta">
                                                    <span class="public-precio-oferta__badge">🔥 Oferta</span>
                                                    <span class="public-precio-oferta__anterior">
                                                        $<?= number_format((int) $modalidad['precio'], 0, ',', '.') ?>
                                                    </span>
                                                    <strong class="public-precio-oferta__actual">
                                                        Ahora $<?= number_format((int) $modalidad['precio_promocional'], 0, ',', '.') ?>
                                                    </strong>
                                                    <span class="public-precio-oferta__detalle">
                                                        <?= number_format((float) $modalidad['porcentaje_descuento'], 0, ',', '.') ?>%
                                                        de descuento durante <?= (int) $modalidad['meses_duracion'] ?> meses
                                                    </span>
                                                </div>
                                            <?php else: ?>
                                                <strong class="public-modalidad-precio">
                                                    $<?= number_format((int) $modalidad['precio'], 0, ',', '.') ?>
                                                </strong>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>

                        <div class="public-promo-matricula">
                            <span>Matrícula</span>
                            <?php if ((int) $curso['matricula_gratis'] === 1): ?>
                                <strong>🎉 Gratis</strong>
                            <?php else: ?>
                                <strong>$<?= number_format((int) $curso['matricula_valor'], 0, ',', '.') ?></strong>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>
</main>

<?php require_once __DIR__ . '/../app/views/layouts/public_footer.php'; ?>
