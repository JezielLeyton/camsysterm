<div class="curso-form-grid">

    <div class="curso-form-principal">

        <h2>Información general</h2>

        <label for="especialidad_id">Especialidad</label>
        <select id="especialidad_id" name="especialidad_id" required>
            <option value="">Seleccionar especialidad</option>

            <?php foreach ($especialidades as $especialidad): ?>
                <option
                    value="<?= (int) $especialidad['id'] ?>"
                    <?= (int) ($curso['especialidad_id'] ?? 0)
                        === (int) $especialidad['id']
                        ? 'selected'
                        : '' ?>>
                    <?= e($especialidad['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="titulo">Título</label>
        <input
            id="titulo"
            type="text"
            name="titulo"
            maxlength="120"
            value="<?= e($curso['titulo'] ?? '') ?>"
            required>

        <label for="descripcion">Descripción</label>
        <textarea
            id="descripcion"
            name="descripcion"
            rows="9"><?= e($curso['descripcion'] ?? '') ?></textarea>

        <div class="curso-form-row">
            <div>
                <label for="matricula_valor">Valor matrícula</label>
                <input
                    id="matricula_valor"
                    type="number"
                    name="matricula_valor"
                    min="0"
                    value="<?= (int) ($curso['matricula_valor'] ?? 35000) ?>">
            </div>

            <div>
                <label for="orden">Orden</label>
                <input
                    id="orden"
                    type="number"
                    name="orden"
                    min="0"
                    value="<?= (int) ($curso['orden'] ?? 0) ?>">
            </div>
        </div>

        <div class="curso-opciones">

            <label class="curso-switch">
                <input
                    type="checkbox"
                    name="promocion"
                    value="1"
                    <?= !empty($curso['promocion']) ? 'checked' : '' ?>>
                <span>
                    <strong>Mostrar en página principal</strong>
                    <small>Se recomienda destacar solo 2 o 3 cursos.</small>
                </span>
            </label>

            <label class="curso-switch">
                <input
                    id="matricula_gratis"
                    type="checkbox"
                    name="matricula_gratis"
                    value="1"
                    <?= !empty($curso['matricula_gratis']) ? 'checked' : '' ?>>
                <span>
                    <strong>Matrícula gratis</strong>
                    <small>Oculta el valor y muestra “Matrícula gratis”.</small>
                </span>
            </label>

            <label class="curso-switch">
                <input
                    type="checkbox"
                    name="activo"
                    value="1"
                    <?= !array_key_exists('activo', $curso)
                        || !empty($curso['activo'])
                        ? 'checked'
                        : '' ?>>
                <span>
                    <strong>Curso activo</strong>
                    <small>Los cursos inactivos no aparecen en el sitio público.</small>
                </span>
            </label>

        </div>

    </div>

    <aside class="curso-form-imagen">

        <h2>Imagen referencial</h2>

        <?php if (!empty($curso['imagen'])): ?>
            <div class="curso-imagen-actual">
                <img
                    src="/img/cursos/<?= e($curso['imagen']) ?>"
                    alt="<?= e($curso['titulo'] ?? 'Curso') ?>">
                <p><?= e($curso['imagen']) ?></p>
            </div>
        <?php else: ?>
            <div class="curso-imagen-placeholder">🎵</div>
        <?php endif; ?>

        <label for="imagen_archivo">Seleccionar imagen</label>
        <input
            id="imagen_archivo"
            type="file"
            name="imagen_archivo"
            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
            <?= $modoFormulario === 'crear' ? 'required' : '' ?>>

        <div class="curso-imagen-ayuda">
            <strong>Conversión automática</strong>
            <p>
                Se guardará como <code>nombre-del-curso.webp</code>.
                Si ya existe, será reemplazada.
            </p>
        </div>

    </aside>

</div>
