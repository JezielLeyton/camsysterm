<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<link rel="stylesheet" href="/css/styles_cursos_publicos_admin.css">

<div class="cursos-admin-page">
    <section class="cursos-admin-header">
        <div>
            <h1>🎓 Cursos públicos</h1>
            <p>Administra la información visible en el sitio web.</p>
        </div>

        <a class="btn" href="/cursos_publicos_admin.php?crear=1">
            + Nuevo curso
        </a>
    </section>

    <?php if (empty($cursos)): ?>

        <section class="cursos-admin-vacio">
            <div>🎼</div>
            <h2>No hay cursos registrados</h2>
        </section>

    <?php else: ?>

        <section class="cursos-admin-grid">

            <?php foreach ($cursos as $curso): ?>

                <article class="curso-admin-card">

                    <div class="curso-admin-card__imagen">

                        <?php if (!empty($curso['imagen'])): ?>
                            <img
                                src="/img/cursos/<?= e($curso['imagen']) ?>"
                                alt="<?= e($curso['titulo']) ?>">
                        <?php else: ?>
                            <div class="curso-admin-sin-imagen">🎵</div>
                        <?php endif; ?>

                        <div class="curso-admin-badges">
                            <span class="<?= (int) $curso['activo']
                                ? 'badge-activo'
                                : 'badge-inactivo' ?>">
                                <?= (int) $curso['activo']
                                    ? 'Activo'
                                    : 'Inactivo' ?>
                            </span>

                            <?php if ((int) $curso['promocion'] === 1): ?>
                                <span class="badge-destacado">⭐ Inicio</span>
                            <?php endif; ?>
                        </div>

                    </div>

                    <div class="curso-admin-card__contenido">

                        <span class="curso-admin-especialidad">
                            <?= e($curso['especialidad']) ?>
                        </span>

                        <h2><?= e($curso['titulo']) ?></h2>

                        <p>
                            <?= e(mb_strimwidth(
                                $curso['descripcion'] ?? '',
                                0,
                                150,
                                '…'
                            )) ?>
                        </p>

                        <div class="curso-admin-resumen">
                            <div>
                                <span>Modalidades</span>
                                <strong><?= count($curso['modalidades']) ?></strong>
                            </div>

                            <div>
                                <span>Matrícula</span>
                                <strong>
                                    <?php if ((int) $curso['matricula_gratis'] === 1): ?>
                                        Gratis
                                    <?php else: ?>
                                        $<?= number_format(
                                            (int) $curso['matricula_valor'],
                                            0,
                                            ',',
                                            '.'
                                        ) ?>
                                    <?php endif; ?>
                                </strong>
                            </div>
                        </div>

                        <div class="curso-admin-card__acciones">
                            <a
                                class="btn-secondary"
                                href="/cursos_publicos_admin.php?editar=<?= (int) $curso['id'] ?>">
                                ✏️ Editar
                            </a>

                            <form
                                method="POST"
                                action="/cursos_publicos_admin.php"
                                onsubmit="return confirm('¿Eliminar este curso y sus modalidades?')">

                                <input type="hidden" name="eliminar_curso" value="1">
                                <input type="hidden" name="id" value="<?= (int) $curso['id'] ?>">

                                <button class="btn-danger" type="submit">
                                    🗑️ Eliminar
                                </button>
                            </form>
                        </div>

                    </div>

                </article>

            <?php endforeach; ?>

        </section>

    <?php endif; ?>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>
