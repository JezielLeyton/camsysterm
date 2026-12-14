<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<link rel="stylesheet" href="/css/styles_cursos_publicos_admin.css">

<div class="curso-form-page">

    <section class="curso-form-header">
        <div>
            <a class="curso-form-volver" href="/cursos_publicos_admin.php">
                ← Volver a cursos
            </a>

            <h1>✏️ <?= e($curso['titulo']) ?></h1>
            <p>Edita la ficha y administra sus modalidades.</p>
        </div>
    </section>

    <?php if (get('guardado') !== null): ?>
        <div class="curso-alert curso-alert--exito">
            Curso actualizado correctamente.
        </div>
    <?php endif; ?>

    <?php if (get('modalidad_guardada') !== null): ?>
        <div class="curso-alert curso-alert--exito">
            Modalidad guardada correctamente.
        </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="curso-alert curso-alert--error">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <?php if (getString('error_modalidad')): ?>
        <div class="curso-alert curso-alert--error">
            <?= e(getString('error_modalidad')) ?>
        </div>
    <?php endif; ?>

    <form
        class="curso-form-card"
        method="POST"
        action="/cursos_publicos_admin.php"
        enctype="multipart/form-data">

        <input type="hidden" name="actualizar_curso" value="1">
        <input type="hidden" name="id" value="<?= (int) $curso['id'] ?>">

        <?php
        $modoFormulario = 'editar';
        require __DIR__ . '/formulario.php';
        ?>

        <div class="curso-form-acciones">
            <button class="btn" type="submit">
                Guardar cambios
            </button>

            <a class="btn-secondary" href="/cursos_publicos_admin.php">
                Volver al listado
            </a>
        </div>

    </form>

    <section class="modalidades-panel">

        <div class="modalidades-panel__header">
            <div>
                <h2>🎵 Modalidades</h2>
                <p>Agrega opciones individuales o grupales.</p>
            </div>

            <span class="modalidades-contador">
                <?= count($curso['modalidades'] ?? []) ?>
            </span>
        </div>

        <form
            class="modalidad-form modalidad-form--nueva"
            method="POST"
            action="/cursos_publicos_admin.php">

            <input type="hidden" name="agregar_modalidad" value="1">
            <input type="hidden" name="curso_id" value="<?= (int) $curso['id'] ?>">

            <div>
                <label>Modalidad</label>
                <select name="tipo" required>
                    <option value="individual">Individual</option>
                    <option value="grupal">Grupal</option>
                </select>
            </div>

            <div>
                <label>Clases por semana</label>
                <input
                    type="number"
                    name="frecuencia"
                    min="1"
                    max="7"
                    value="1"
                    required>
            </div>

            <div>
                <label>Precio</label>
                <select name="precio_id" required>
                    <option value="">Seleccionar precio</option>

                    <?php foreach ($precios as $precio): ?>
                        <option value="<?= (int) $precio['id'] ?>">
                            <?= e(ucfirst($precio['tipo'])) ?>
                            · <?= (int) $precio['frecuencia'] ?>
                            clase<?= (int) $precio['frecuencia'] === 1 ? '' : 's' ?>
                            · $<?= number_format(
                                (int) $precio['precio'],
                                0,
                                ',',
                                '.'
                            ) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label>Orden</label>
                <input type="number" name="orden" min="0" value="0">
            </div>

            <label class="curso-switch modalidad-switch">
                <input type="checkbox" name="activo" value="1" checked>
                <span>Activa</span>
            </label>

            <button class="btn" type="submit">
                + Agregar
            </button>

        </form>

        <div class="modalidades-lista">

            <?php if (empty($curso['modalidades'])): ?>

                <div class="modalidades-vacio">
                    Todavía no hay modalidades registradas.
                </div>

            <?php else: ?>

                <?php foreach ($curso['modalidades'] as $modalidad): ?>

                    <article class="modalidad-card">

                        <form
                            class="modalidad-form"
                            method="POST"
                            action="/cursos_publicos_admin.php">

                            <input type="hidden" name="actualizar_modalidad" value="1">
                            <input type="hidden" name="curso_id" value="<?= (int) $curso['id'] ?>">
                            <input type="hidden" name="modalidad_id" value="<?= (int) $modalidad['id'] ?>">

                            <div>
                                <label>Modalidad</label>
                                <select name="tipo" required>
                                    <option
                                        value="individual"
                                        <?= $modalidad['tipo'] === 'individual'
                                            ? 'selected'
                                            : '' ?>>
                                        Individual
                                    </option>

                                    <option
                                        value="grupal"
                                        <?= $modalidad['tipo'] === 'grupal'
                                            ? 'selected'
                                            : '' ?>>
                                        Grupal
                                    </option>
                                </select>
                            </div>

                            <div>
                                <label>Clases por semana</label>
                                <input
                                    type="number"
                                    name="frecuencia"
                                    min="1"
                                    max="7"
                                    value="<?= (int) $modalidad['frecuencia'] ?>"
                                    required>
                            </div>

                            <div>
                                <label>Precio</label>
                                <select name="precio_id" required>

                                    <?php foreach ($precios as $precio): ?>
                                        <option
                                            value="<?= (int) $precio['id'] ?>"
                                            <?= (int) $modalidad['precio_id']
                                                === (int) $precio['id']
                                                ? 'selected'
                                                : '' ?>>

                                            <?= e(ucfirst($precio['tipo'])) ?>
                                            · <?= (int) $precio['frecuencia'] ?>
                                            clase<?= (int) $precio['frecuencia'] === 1 ? '' : 's' ?>
                                            · $<?= number_format(
                                                (int) $precio['precio'],
                                                0,
                                                ',',
                                                '.'
                                            ) ?>
                                        </option>
                                    <?php endforeach; ?>

                                </select>
                            </div>

                            <div>
                                <label>Orden</label>
                                <input
                                    type="number"
                                    name="orden"
                                    min="0"
                                    value="<?= (int) $modalidad['orden'] ?>">
                            </div>

                            <label class="curso-switch modalidad-switch">
                                <input
                                    type="checkbox"
                                    name="activo"
                                    value="1"
                                    <?= (int) $modalidad['activo'] ? 'checked' : '' ?>>
                                <span>Activa</span>
                            </label>

                            <button class="btn-secondary" type="submit">
                                Guardar
                            </button>

                        </form>

                        <form
                            class="modalidad-eliminar"
                            method="POST"
                            action="/cursos_publicos_admin.php"
                            onsubmit="return confirm('¿Eliminar esta modalidad?')">

                            <input type="hidden" name="eliminar_modalidad" value="1">
                            <input type="hidden" name="curso_id" value="<?= (int) $curso['id'] ?>">
                            <input type="hidden" name="modalidad_id" value="<?= (int) $modalidad['id'] ?>">

                            <button class="btn-danger" type="submit">
                                Eliminar
                            </button>
                        </form>

                    </article>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

    </section>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const gratis = document.getElementById('matricula_gratis');
        const valor = document.getElementById('matricula_valor');

        if (!gratis || !valor) {
            return;
        }

        const valorInicial = valor.value;

        function actualizarMatricula() {
            valor.disabled = gratis.checked;

            if (gratis.checked) {
                valor.value = '0';
            } else if (valor.value === '0') {
                valor.value = valorInicial || '35000';
            }
        }

        gratis.addEventListener('change', actualizarMatricula);
        actualizarMatricula();
    });
</script>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>
