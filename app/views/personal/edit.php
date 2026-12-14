<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">

    <h1>✏️ Editar Personal</h1>

    <form method="POST" action="personal.php">

        <input type="hidden" name="actualizar" value="1">
        <input type="hidden" name="id" value="<?= (int) $personal['id'] ?>">

        <label>Nombre</label>
        <input type="text" name="nombre" value="<?= e($personal['nombre']) ?>" required>

        <label>RUT</label>
        <input type="text" name="rut" value="<?= e($personal['rut']) ?>">

        <label>Teléfono</label>
        <input type="text" name="telefono" value="<?= e($personal['telefono']) ?>">

        <label>Email</label>
        <input type="email" name="email" value="<?= e($personal['email']) ?>">

        <label>Cargo</label>
        <select name="cargo" id="cargo" required>
            <?php
            $cargos = [
                'profesor' => 'Profesor',
                'secretaria' => 'Secretaria',
                'marketing' => 'Marketing',
                'administracion' => 'Administración',
                'otro' => 'Otro'
            ];

            foreach ($cargos as $value => $label):
            ?>
                <option value="<?= e($value) ?>" <?= $personal['cargo'] === $value ? 'selected' : '' ?>>
                    <?= e($label) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <div id="profesor_asociado">
            <label>Profesor asociado</label>

            <select name="profesor_id">

                <option value="">No aplica</option>

                <?php foreach ($profesores as $profesor): ?>

                    <option
                        value="<?= (int)$profesor['id'] ?>"
                        <?= (int)$personal['profesor_id'] === (int)$profesor['id'] ? 'selected' : '' ?>>

                        <?= e($profesor['nombre']) ?>

                    </option>

                <?php endforeach; ?>

            </select>
        </div>

        <label>Tipo de pago</label>

        <select name="tipo_pago" id="tipo_pago" required>

            <?php

            $tipos = [
                'contrato_boleta' => 'Contrato + boleta',
                'solo_boleta' => 'Solo boleta',
                'sueldo_fijo' => 'Sueldo fijo',
                'servicio_mensual' => 'Servicio mensual',
                'otro' => 'Otro'
            ];

            foreach ($tipos as $value => $label):

            ?>

                <option
                    value="<?= e($value) ?>"
                    <?= $personal['tipo_pago'] === $value ? 'selected' : '' ?>>

                    <?= e($label) ?>

                </option>

            <?php endforeach; ?>

        </select>

        <div id="campos_contrato">

            <label>Sueldo base</label>
            <input
                type="number"
                name="sueldo_base"
                value="<?= (int)$personal['sueldo_base'] ?>"
                min="0">

            <label>Gratificación (%)</label>
            <input
                type="number"
                step="0.01"
                name="gratificacion_porcentaje"
                value="<?= e($personal['gratificacion_porcentaje']) ?>"
                readonly>

            <label>AFP</label>

            <select name="afp_id">

                <option value="">Seleccione AFP</option>

                <?php foreach ($afps as $afp): ?>

                    <option
                        value="<?= (int)$afp['id'] ?>"
                        <?= (int)$personal['afp_id'] === (int)$afp['id'] ? 'selected' : '' ?>>

                        <?= e($afp['nombre']) ?>
                        -
                        <?= e($afp['porcentaje']) ?>%

                    </option>

                <?php endforeach; ?>

            </select>

            <label>Salud (%)</label>
            <input
                type="number"
                step="0.01"
                name="salud_porcentaje"
                value="<?= e($personal['salud_porcentaje']) ?>"
                readonly>

            <label>Seguro cesantía (%)</label>
            <input
                type="number"
                step="0.01"
                name="seguro_cesantia_porcentaje"
                value="<?= e($personal['seguro_cesantia_porcentaje']) ?>"
                readonly>

            <label>Movilización</label>
            <input
                type="number"
                name="movilizacion"
                value="<?= (int)$personal['movilizacion'] ?>"
                min="0">

            <label>Colación</label>
            <input
                type="number"
                name="colacion"
                value="<?= (int)$personal['colacion'] ?>"
                min="0">

            <hr>

            <p>
                <strong>Imponible actual:</strong>
                $<?= number_format((int)$personal['imponible_contrato'], 0, ',', '.') ?>
            </p>

            <p>
                <strong>Líquido contrato:</strong>
                $<?= number_format((int)$personal['liquido_contrato'], 0, ',', '.') ?>
            </p>

            <p>
                <strong>No imponible:</strong>
                $<?= number_format(
                        (int)$personal['movilizacion'] + (int)$personal['colacion'],
                        0,
                        ',',
                        '.'
                    ) ?>
            </p>

            <p>
                <strong>Líquido total estimado:</strong>

                $<?= number_format(
                        (int)$personal['liquido_contrato']
                            + (int)$personal['movilizacion']
                            + (int)$personal['colacion'],
                        0,
                        ',',
                        '.'
                    ) ?>

            </p>

            <small>
                El imponible y líquido se recalcularán automáticamente al guardar.
            </small>

        </div>

        <div id="campo_monto_fijo">

            <label>Monto fijo / mensual</label>

            <input
                type="number"
                name="monto_fijo"
                value="<?= (int)$personal['monto_fijo'] ?>">

        </div>

        <label>Horario</label>

        <textarea
            name="horario"
            rows="3"><?= e($personal['horario']) ?></textarea>

        <label>Estado</label>

        <select name="activo">

            <option value="1" <?= (int)$personal['activo'] === 1 ? 'selected' : '' ?>>
                Activo
            </option>

            <option value="0" <?= (int)$personal['activo'] === 0 ? 'selected' : '' ?>>
                Inactivo
            </option>

        </select>

        <label>Observación</label>

        <textarea
            name="observacion"
            rows="3"><?= e($personal['observacion']) ?></textarea>

        <br><br>

        <button type="submit">
            Guardar cambios
        </button>

        <a class="btn-secondary" href="personal.php">
            Cancelar
        </a>

    </form>

</div>

<script>
    const cargo = document.getElementById('cargo');
    const tipoPago = document.getElementById('tipo_pago');

    const profesorAsociado = document.getElementById('profesor_asociado');
    const camposContrato = document.getElementById('campos_contrato');
    const campoMontoFijo = document.getElementById('campo_monto_fijo');

    function actualizarFormulario() {

        profesorAsociado.style.display =
            cargo.value === 'profesor' ?
            'block' :
            'none';

        camposContrato.style.display = 'none';
        campoMontoFijo.style.display = 'none';

        if (
            tipoPago.value === 'contrato_boleta' ||
            tipoPago.value === 'sueldo_fijo'
        ) {
            camposContrato.style.display = 'block';
        }

        if (
            tipoPago.value === 'servicio_mensual' ||
            tipoPago.value === 'otro'
        ) {
            campoMontoFijo.style.display = 'block';
        }

    }

    cargo.addEventListener('change', actualizarFormulario);
    tipoPago.addEventListener('change', actualizarFormulario);

    actualizarFormulario();
</script>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>