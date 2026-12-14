<?php
$seleccionadas = [];

if (!empty($promocion['modalidades'])) {
    $seleccionadas = array_map(
        'intval',
        array_column(
            $promocion['modalidades'],
            'id'
        )
    );
}

if (!empty($_POST['modalidades'])) {
    $seleccionadas = array_map(
        'intval',
        (array) $_POST['modalidades']
    );
}
?>

<div class="promo-form-grid">

    <section class="promo-form-card">

        <h2>Información general</h2>

        <label for="nombre">Nombre</label>
        <input
            id="nombre"
            type="text"
            name="nombre"
            maxlength="120"
            value="<?= e($promocion['nombre'] ?? '') ?>"
            required>

        <label for="descripcion">Descripción</label>
        <textarea
            id="descripcion"
            name="descripcion"
            rows="4"><?= e($promocion['descripcion'] ?? '') ?></textarea>

        <div class="promo-fields-grid">

            <div>
                <label for="porcentaje_descuento">
                    Descuento (%)
                </label>

                <input
                    id="porcentaje_descuento"
                    type="number"
                    name="porcentaje_descuento"
                    min="0.01"
                    max="100"
                    step="0.01"
                    value="<?= e(
                        $promocion['porcentaje_descuento']
                        ?? ''
                    ) ?>"
                    required>
            </div>

            <div>
                <label for="meses_duracion">
                    Duración (meses)
                </label>

                <input
                    id="meses_duracion"
                    type="number"
                    name="meses_duracion"
                    min="1"
                    step="1"
                    value="<?= e(
                        $promocion['meses_duracion']
                        ?? ''
                    ) ?>"
                    required>
            </div>

            <div>
                <label for="estado">Estado</label>

                <select id="estado" name="estado">
                    <?php
                    $estados = [
                        'borrador' => 'Borrador',
                        'programada' => 'Programada',
                        'activa' => 'Activa',
                        'finalizada' => 'Finalizada',
                        'cancelada' => 'Cancelada',
                    ];

                    $estadoActual =
                        $promocion['estado']
                        ?? 'borrador';
                    ?>

                    <?php foreach ($estados as $valor => $texto): ?>
                        <option
                            value="<?= e($valor) ?>"
                            <?= $estadoActual === $valor
                                ? 'selected'
                                : '' ?>>

                            <?= e($texto) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="prioridad">Prioridad</label>

                <input
                    id="prioridad"
                    type="number"
                    name="prioridad"
                    min="0"
                    step="1"
                    value="<?= e(
                        $promocion['prioridad']
                        ?? 0
                    ) ?>">
            </div>

            <div>
                <label for="fecha_inicio">
                    Inicio contratación
                </label>

                <input
                    id="fecha_inicio"
                    type="date"
                    name="fecha_inicio"
                    value="<?= e(
                        $promocion['fecha_inicio']
                        ?? ''
                    ) ?>">
            </div>

            <div>
                <label for="fecha_fin">
                    Término contratación
                </label>

                <input
                    id="fecha_fin"
                    type="date"
                    name="fecha_fin"
                    value="<?= e(
                        $promocion['fecha_fin']
                        ?? ''
                    ) ?>">
            </div>

        </div>

        <label class="promo-check">
            <input
                type="checkbox"
                name="mostrar_web"
                value="1"
                <?= !isset($promocion['mostrar_web'])
                    || (int) $promocion['mostrar_web'] === 1
                    ? 'checked'
                    : '' ?>>

            Mostrar en el sitio web
        </label>

        <label class="promo-check">
            <input
                type="checkbox"
                name="activo"
                value="1"
                <?= !isset($promocion['activo'])
                    || (int) $promocion['activo'] === 1
                    ? 'checked'
                    : '' ?>>

            Registro activo
        </label>

    </section>

    <section class="promo-form-card">

        <h2>Modalidades incluidas</h2>

        <p class="promo-help">
            Selecciona los cursos y modalidades donde se podrá contratar esta promoción.
        </p>

        <div class="promo-modalities">

            <?php foreach ($modalidades as $modalidad): ?>

                <?php
                $frecuencia =
                    (int) $modalidad['frecuencia'];

                $textoFrecuencia =
                    $frecuencia === 1
                        ? '1 clase por semana'
                        : $frecuencia
                            . ' clases por semana';
                ?>

                <label class="promo-modality-option">

                    <input
                        type="checkbox"
                        name="modalidades[]"
                        value="<?= (int) $modalidad['id'] ?>"
                        <?= in_array(
                            (int) $modalidad['id'],
                            $seleccionadas,
                            true
                        ) ? 'checked' : '' ?>>

                    <span>
                        <strong>
                            <?= e($modalidad['curso']) ?>
                        </strong>

                        <small>
                            <?= e(ucfirst($modalidad['tipo'])) ?>
                            · <?= e($textoFrecuencia) ?>

                            <?php if (!empty($modalidad['precio'])): ?>
                                · $<?= number_format(
                                    (int) $modalidad['precio'],
                                    0,
                                    ',',
                                    '.'
                                ) ?>
                            <?php endif; ?>
                        </small>
                    </span>
                </label>

            <?php endforeach; ?>

        </div>

    </section>

</div>
