<?php
$promocion = $_POST;
require_once __DIR__ . '/../layouts/dashboard_header.php';
?>

<link rel="stylesheet" href="/css/styles_promociones.css">

<div class="promo-page">

    <section class="promo-header">
        <div>
            <a class="promo-back" href="/promociones.php">
                ← Volver
            </a>

            <span class="promo-eyebrow">Comercial</span>
            <h1>➕ Nueva promoción</h1>
        </div>
    </section>

    <?php if (!empty($error)): ?>
        <div class="promo-alert promo-alert--error">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="/promociones.php">

        <input type="hidden" name="crear" value="1">

        <?php require __DIR__ . '/_form.php'; ?>

        <div class="promo-actions">
            <button class="btn" type="submit">
                Guardar promoción
            </button>

            <a class="btn-secondary" href="/promociones.php">
                Cancelar
            </a>
        </div>

    </form>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>
