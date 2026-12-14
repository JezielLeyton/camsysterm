<?php if ((int) $totalPaginas > 1): ?>

    <div class="paginacion">

        <?php if ((int) $pagina > 1): ?>

            <a class="btn-secondary"
                href="<?= e($baseUrl) ?>?<?= e(http_build_query(array_merge($_GET, [
                                                'pagina' => (int) $pagina - 1
                                            ]))) ?>">
                ⬅ Anterior
            </a>

        <?php endif; ?>

        <span>
            Página <?= (int) $pagina ?> de <?= (int) $totalPaginas ?>
        </span>

        <?php if ((int) $pagina < (int) $totalPaginas): ?>

            <a class="btn"
                href="<?= e($baseUrl) ?>?<?= e(http_build_query(array_merge($_GET, [
                                                'pagina' => (int) $pagina + 1
                                            ]))) ?>">
                Siguiente ➡
            </a>

        <?php endif; ?>

    </div>

<?php endif; ?>