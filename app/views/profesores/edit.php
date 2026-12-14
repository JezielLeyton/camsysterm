<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">
    <h1>✏️ Editar Profesor</h1>

    <form method="POST" action="profesores.php">

        <input type="hidden" name="actualizar" value="1">
        <input type="hidden" name="id" value="<?= (int) $profesor['id'] ?>">

        <label>RUT</label><br>
        <input type="text" name="rut" value="<?= e($profesor['rut']) ?>" required><br><br>

        <label>Nombre</label><br>
        <input type="text" name="nombre" value="<?= e($profesor['nombre']) ?>" required><br><br>

        <label>Dirección</label><br>
        <input type="text" name="direccion" value="<?= e($profesor['direccion']) ?>"><br><br>

        <label>Teléfono</label><br>
        <input type="text" name="telefono" value="<?= e($profesor['telefono']) ?>"><br><br>

        <label>Email</label><br>
        <input type="email" name="email" value="<?= e($profesor['email']) ?>"><br><br>

        <hr>

        <h2>💼 Información laboral</h2>

        <label>Tipo de pago</label>
        <select name="tipo_pago" id="tipo_pago">
            <option value="">No configurar</option>
            <option value="contrato_boleta" <?= ($personalLaboral['tipo_pago'] ?? '') === 'contrato_boleta' ? 'selected' : '' ?>>
                Contrato + boleta
            </option>
            <option value="solo_boleta" <?= ($personalLaboral['tipo_pago'] ?? '') === 'solo_boleta' ? 'selected' : '' ?>>
                Solo boleta
            </option>
        </select>

        <div id="campos_contrato">
            <label>Imponible contrato</label>
            <input type="number" name="imponible_contrato"
                value="<?= (int) ($personalLaboral['imponible_contrato'] ?? 0) ?>">

            <label>Líquido contrato</label>
            <input type="number" name="liquido_contrato"
                value="<?= (int) ($personalLaboral['liquido_contrato'] ?? 0) ?>">
        </div>

        <label>Horario laboral</label>
        <textarea name="horario_laboral" rows="3"><?= e($personalLaboral['horario'] ?? '') ?></textarea>

        <label>Estado laboral</label>
        <select name="activo_laboral">
            <option value="1" <?= (int) ($personalLaboral['activo'] ?? 1) === 1 ? 'selected' : '' ?>>Activo</option>
            <option value="0" <?= (int) ($personalLaboral['activo'] ?? 1) === 0 ? 'selected' : '' ?>>Inactivo</option>
        </select>

        <label>Observación laboral</label>
        <textarea name="observacion_laboral" rows="3"><?= e($personalLaboral['observacion'] ?? '') ?></textarea>

        <script>
            const tipoPago = document.getElementById('tipo_pago');
            const camposContrato = document.getElementById('campos_contrato');

            function actualizarCamposLaborales() {
                camposContrato.style.display = tipoPago.value === 'contrato_boleta' ? 'block' : 'none';
            }

            tipoPago.addEventListener('change', actualizarCamposLaborales);
            actualizarCamposLaborales();
        </script>

        <br><br>

        <button class="btn" type="submit">Actualizar</button>

    </form>

    <hr>

    <h2>🎵 Especialidades</h2>

    <form method="POST" action="profesores.php">

        <input type="hidden" name="asignar" value="1">
        <input type="hidden" name="profesor_id" value="<?= (int) $profesor['id'] ?>">

        <select name="especialidad_id">
            <?php while ($esp = $especialidades->fetch(PDO::FETCH_ASSOC)) : ?>
                <option value="<?= (int) $esp['id'] ?>">
                    <?= e($esp['nombre']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <button class="btn" type="submit">Agregar</button>

    </form>

    <br>

    <ul>
        <?php foreach ($esp_profesor as $esp): ?>
            <li>
                <?= e($esp['nombre']) ?>
                <a class="btn-danger"
                    href="profesores.php?editar=<?= (int) $profesor['id'] ?>&quitar=<?= (int) $esp['id'] ?>">
                    ❌ Quitar
                </a>
            </li>
        <?php endforeach; ?>
    </ul>

    <br>
    <a class="btn-secondary" href="profesores.php">⬅ Volver</a>
</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>