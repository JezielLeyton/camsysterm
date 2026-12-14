<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../app/controllers/PublicController.php';
require_once __DIR__ . '/../app/controllers/EventoPublicoController.php';

$publicController = new PublicController($db);
$eventoController = new EventoPublicoController($db);

$cursosPromocion = $publicController->cursosPromocion(3);
$promocionActiva = $publicController->promocionActiva();
$eventosInicio = $eventoController->eventosInicio(2);

require_once __DIR__ . '/../app/views/layouts/public_header.php';
?>

<main class="contenedor public-main">

    <section class="public-noticias">

        <h2>Noticias y presentaciones</h2>

        <?php while ($evento = $eventosInicio->fetch(PDO::FETCH_ASSOC)): ?>

            <article class="public-card">

                <?php if (!empty($evento['portada_archivo'])): ?>

                    <div class="public-card__img">
                        <img
                            src="/img/<?= e($evento['carpeta_imagenes']) ?>/grande/<?= e($evento['portada_archivo']) ?>"
                            alt="<?= e($evento['titulo']) ?>">
                    </div>

                <?php elseif (!empty($evento['portada'])): ?>

                    <div class="public-card__img">
                        <img
                            src="<?= e($evento['portada']) ?>"
                            alt="<?= e($evento['titulo']) ?>">
                    </div>

                <?php endif; ?>

                <div class="public-card__body">

                    <h3><?= e($evento['titulo']) ?></h3>

                    <?php if (!empty($evento['subtitulo'])): ?>
                        <p><?= e($evento['subtitulo']) ?></p>
                    <?php endif; ?>

                    <a class="public-btn" href="/evento.php?codigo=<?= e($evento['codigo']) ?>">
                        Leer más
                    </a>

                </div>

            </article>

        <?php endwhile; ?>

    </section>

    <aside class="public-promociones">

        <h2>Cursos destacados</h2>

        <?php if (empty($cursosPromocion)): ?>

            <article class="public-promo-card">
                <div class="public-promo-card__body">
                    <p>Próximamente publicaremos nuevos cursos destacados.</p>
                </div>
            </article>

        <?php else: ?>

            <?php foreach ($cursosPromocion as $curso): ?>

                <article class="public-promo-card">

                    <?php if (!empty($curso['imagen'])): ?>
                        <div class="public-promo-card__img">
                            <img
                                src="/img/cursos/<?= e($curso['imagen']) ?>"
                                alt="<?= e($curso['titulo']) ?>"
                                loading="lazy">
                        </div>
                    <?php endif; ?>

                    <div class="public-promo-card__body">

                        <h3><?= e($curso['titulo']) ?></h3>

                        <?php if (!empty($curso['descripcion'])): ?>
                            <p class="public-promo-descripcion">
                                <?= e($curso['descripcion']) ?>
                            </p>
                        <?php endif; ?>

                        <div class="public-promo-modalidades">

                            <h4>Modalidades</h4>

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
                                            <strong>
                                                <?= $esIndividual ? '🎵 Individual' : '👥 Grupal' ?>
                                            </strong>
                                            <span><?= e($textoClases) ?></span>
                                        </div>

                                        <?php if ($modalidad['precio'] !== null): ?>

                                            <?php if ($tienePromocion): ?>

                                                <div class="public-precio-oferta">

                                                    <span class="public-precio-oferta__badge">
                                                        🔥 Oferta
                                                    </span>

                                                    <span class="public-precio-oferta__anterior">Antes
                                                        $<?= number_format(
                                                                (int) $modalidad['precio'],
                                                                0,
                                                                ',',
                                                                '.'
                                                            ) ?>
                                                    </span>

                                                    <strong class="public-precio-oferta__actual">
                                                        Ahora
                                                        $<?= number_format(
                                                                (int) $modalidad['precio_promocional'],
                                                                0,
                                                                ',',
                                                                '.'
                                                            ) ?>
                                                    </strong>

                                                    <span class="public-precio-oferta__detalle">
                                                        <?= number_format(
                                                            (float) $modalidad['porcentaje_descuento'],
                                                            0,
                                                            ',',
                                                            '.'
                                                        ) ?>% de descuento durante
                                                        <?= (int) $modalidad['meses_duracion'] ?> meses
                                                    </span>

                                                </div>

                                            <?php else: ?>

                                                <strong class="public-modalidad-precio">
                                                    $<?= number_format(
                                                            (int) $modalidad['precio'],
                                                            0,
                                                            ',',
                                                            '.'
                                                        ) ?>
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
                                <strong>
                                    $<?= number_format(
                                            (int) $curso['matricula_valor'],
                                            0,
                                            ',',
                                            '.'
                                        ) ?>
                                </strong>
                            <?php endif; ?>

                        </div>

                        <!-- <a class="public-btn" href="/cursos_publicos.php#curso-<?= (int) $curso['id'] ?>">
                            Ver curso
                        </a> -->

                    </div>

                </article>

            <?php endforeach; ?>

        <?php endif; ?>

        <a class="public-btn public-btn--todos" href="/cursos_publicos.php">
            Ver todos los cursos
        </a>

    </aside>

</main>

<?php
require_once __DIR__ . '/../app/views/layouts/public_footer.php';
?>