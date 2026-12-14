<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<link rel="stylesheet" href="/css/styles_cursos_publicos_admin.css">

<div class="curso-form-page">

    <section class="curso-form-header">
        <div>
            <h1>➕ Nuevo curso público</h1>
            <p>Crea la ficha general y luego agrega sus modalidades.</p>
        </div>

        <a class="btn-secondary" href="/cursos_publicos_admin.php">
            ← Volver
        </a>
    </section>

    <?php if (!empty($error)): ?>
        <div class="curso-alert curso-alert--error">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <form
        class="curso-form-card"
        method="POST"
        action="/cursos_publicos_admin.php"
        enctype="multipart/form-data">

        <input type="hidden" name="crear_curso" value="1">

        <?php
        $modoFormulario = 'crear';
        require __DIR__ . '/formulario.php';
        ?>

        <div class="curso-form-acciones">
            <button class="btn" type="submit">
                Guardar y agregar modalidades
            </button>

            <a class="btn-secondary" href="/cursos_publicos_admin.php">
                Cancelar
            </a>
        </div>

    </form>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>
