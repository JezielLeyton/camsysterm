<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../app/controllers/EventoPublicoController.php';

$controller = new EventoPublicoController($db);

$codigo = getString('codigo');

if (!$codigo) {
    die('Evento no válido');
}

$evento = $controller->buscarPorCodigo($codigo);

if (!$evento) {
    die('Evento no encontrado');
}

$imagenes = $controller->imagenesEvento((int) $evento['id']);

$rutasGrandes = [];

foreach ($imagenes as $img) {
    $rutasGrandes[] =
        'img/' .
        $evento['carpeta_imagenes'] .
        '/grande/' .
        $img['archivo'];
}

require_once __DIR__ . '/../app/views/layouts/public_header.php';
?>

<main class="contenedor public-page">

    <article class="public-card noticia-detalle">

        <div class="public-card__body">

            <h2><?= e($evento['titulo']) ?></h2>

            <?php if (!empty($evento['subtitulo'])): ?>
                <p class="noticia-fecha">
                    <?= e($evento['subtitulo']) ?>
                </p>
            <?php endif; ?>

            <?php if (!empty($evento['descripcion'])): ?>
                <div class="evento-descripcion">
                    <?= nl2br(e($evento['descripcion'])) ?>
                </div>
            <?php endif; ?>

            <h3>📸 Galería</h3>

            <?php if (empty($imagenes)): ?>

                <p>No hay imágenes disponibles todavía.</p>

            <?php else: ?>

                <div class="galeria-miniaturas">

                    <?php foreach ($imagenes as $i => $img): ?>

                        <button
                            class="galeria-thumb"
                            type="button"
                            data-index="<?= (int) $i ?>">

                            <img
                                src="img/<?= e($evento['carpeta_imagenes']) ?>/thumb/<?= e($img['archivo']) ?>"
                                alt="<?= e($evento['titulo']) ?>">

                        </button>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </div>

    </article>

</main>

<div class="lightbox" id="lightbox">

    <button class="lightbox__cerrar" id="cerrarLightbox">×</button>

    <button class="lightbox__nav lightbox__prev" id="prevImagen">‹</button>

    <div class="lightbox__contenido">

        <img id="lightboxImagen" src="" alt="<?= e($evento['titulo']) ?>">

        <p id="lightboxContador"></p>

    </div>

    <button class="lightbox__nav lightbox__next" id="nextImagen">›</button>

</div>

<script>
    const imagenes = <?= json_encode($rutasGrandes) ?>;
    let indiceActual = 0;

    const lightbox = document.getElementById('lightbox');
    const lightboxImagen = document.getElementById('lightboxImagen');
    const contador = document.getElementById('lightboxContador');

    function abrirImagen() {
        if (imagenes.length === 0) return;

        lightboxImagen.src = imagenes[indiceActual];
        contador.textContent = (indiceActual + 1) + ' / ' + imagenes.length;
        lightbox.classList.add('lightbox--activo');
    }

    document.querySelectorAll('.galeria-thumb').forEach(btn => {
        btn.addEventListener('click', () => {
            indiceActual = parseInt(btn.dataset.index);
            abrirImagen();
        });
    });

    document.getElementById('cerrarLightbox').addEventListener('click', () => {
        lightbox.classList.remove('lightbox--activo');
    });

    document.getElementById('prevImagen').addEventListener('click', () => {
        indiceActual = (indiceActual - 1 + imagenes.length) % imagenes.length;
        abrirImagen();
    });

    document.getElementById('nextImagen').addEventListener('click', () => {
        indiceActual = (indiceActual + 1) % imagenes.length;
        abrirImagen();
    });

    document.addEventListener('keydown', e => {
        if (!lightbox.classList.contains('lightbox--activo')) return;

        if (e.key === 'Escape') {
            lightbox.classList.remove('lightbox--activo');
        }

        if (e.key === 'ArrowLeft') {
            document.getElementById('prevImagen').click();
        }

        if (e.key === 'ArrowRight') {
            document.getElementById('nextImagen').click();
        }
    });

    lightbox.addEventListener('click', e => {
        if (e.target === lightbox) {
            lightbox.classList.remove('lightbox--activo');
        }
    });
</script>

<?php require_once __DIR__ . '/../app/views/layouts/public_footer.php'; ?>