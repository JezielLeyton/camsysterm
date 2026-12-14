<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<link rel="stylesheet" href="/css/styles_promociones.css">

<div class="promo-page">

    <section class="promo-header">
        <div>
            <a class="promo-back" href="/promociones.php">
                ← Volver
            </a>

            <span class="promo-eyebrow">Comercial</span>
            <h1>✏️ Editar promoción</h1>
            <p><?= e($promocion['nombre'] ?? '') ?></p>
        </div>
    </section>

    <?php if (!empty($error)): ?>
        <div class="promo-alert promo-alert--error">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <?php if (getString('duplicada')): ?>
        <div class="promo-alert promo-alert--success">
            La promoción fue duplicada como borrador.
        </div>
    <?php endif; ?>

    <form method="POST" action="/promociones.php">

        <input type="hidden" name="actualizar" value="1">
        <input
            type="hidden"
            name="id"
            value="<?= (int) $promocion['id'] ?>">

        <?php require __DIR__ . '/_form.php'; ?>

        <div class="promo-actions">
            <button class="btn" type="submit">
                Actualizar promoción
            </button>

            <a
                class="btn-secondary"
                href="/promociones.php?ver=<?= (int) $promocion['id'] ?>">
                Cancelar
            </a>
        </div>

    </form>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>
