<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">

    <h1>➕ Nuevo Personal</h1>

    <form method="POST" action="personal.php">

        <input type="hidden" name="crear" value="1">

        <label>Nombre</label>
        <input type="text" name="nombre" required>

        <label>RUT</label>
        <input type="text" name="rut">

        <label>Teléfono</label>
        <input type="text" name="telefono">

        <label>Email</label>
        <input type="email" name="email">

        <label>Cargo</label>
        <select name="cargo" id="cargo" required>
            <option value="">Seleccione</option>
            <option value="profesor">Profesor</option>
            <option value="secretaria">Secretaria</option>
            <option value="marketing">Marketing</option>
            <option value="administracion">Administración</option>
            <option value="otro">Otro</option>
        </select>

        <div id="profesor_asociado">
            <label>Profesor asociado</label>
            <select name="profesor_id">
                <option value="">Seleccione profesor</option>
                <?php foreach ($profesores as $profesor): ?>
                    <option value="<?= (int) $profesor['id'] ?>">
                        <?= e($profesor['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <label>Tipo de pago</label>
        <select name="tipo_pago" id="tipo_pago" required>
            <option value="">Seleccione</option>
            <option value="contrato_boleta">Contrato + boleta</option>
            <option value="solo_boleta">Solo boleta</option>
            <option value="sueldo_fijo">Sueldo fijo</option>
            <option value="servicio_mensual">Servicio mensual</option>
            <option value="otro">Otro</option>
        </select>

        <div id="campos_contrato">

            <label>Sueldo base</label>
            <input type="number" id="sueldo_base" name="sueldo_base" value="0" min="0">

            <label>Gratificación (%)</label>
            <input type="number" id="gratificacion_porcentaje" step="0.01" name="gratificacion_porcentaje" value="25.00" readonly>

            <label>AFP</label>
            <select name="afp_id" id="afp_id">
                <option value="" data-porcentaje="0">Seleccione AFP</option>
                <?php foreach ($afps as $afp): ?>
                    <option value="<?= (int) $afp['id'] ?>" data-porcentaje="<?= e($afp['porcentaje']) ?>">
                        <?= e($afp['nombre']) ?> - <?= e($afp['porcentaje']) ?>%
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Salud (%)</label>
            <input type="number" id="salud_porcentaje" step="0.01" name="salud_porcentaje" value="7.00" readonly>

            <label>Seguro cesantía (%)</label>
            <input type="number" id="seguro_cesantia_porcentaje" step="0.01" name="seguro_cesantia_porcentaje" value="0.60" readonly>

            <label>Movilización</label>
            <input type="number" id="movilizacion" name="movilizacion" value="0" min="0">

            <label>Colación</label>
            <input type="number" id="colacion" name="colacion" value="0" min="0">

            <p>
                <small>
                    El imponible y líquido contrato se calculan automáticamente al guardar.
                    La movilización y colación son haberes no imponibles.
                </small>
            </p>

            <div class="panel" id="resumen_contrato">
                <h3>🧾 Vista previa del sueldo</h3>

                <table>
                    <tr>
                        <td>Sueldo base</td>
                        <td id="r_base">$0</td>
                    </tr>

                    <tr>
                        <td>Gratificación</td>
                        <td id="r_gratificacion">$0</td>
                    </tr>

                    <tr>
                        <td><strong>Imponible</strong></td>
                        <td id="r_imponible"><strong>$0</strong></td>
                    </tr>

                    <tr>
                        <td>AFP</td>
                        <td id="r_afp">-$0</td>
                    </tr>

                    <tr>
                        <td>Salud</td>
                        <td id="r_salud">-$0</td>
                    </tr>

                    <tr>
                        <td>Seguro cesantía</td>
                        <td id="r_cesantia">-$0</td>
                    </tr>

                    <tr>
                        <td>Movilización</td>
                        <td id="r_movilizacion">$0</td>
                    </tr>

                    <tr>
                        <td>Colación</td>
                        <td id="r_colacion">$0</td>
                    </tr>

                    <tr>
                        <td><strong>Total no imponible</strong></td>
                        <td id="r_no_imponible"><strong>$0</strong></td>
                    </tr>

                    <tr>
                        <th>Líquido estimado</th>
                        <th id="r_liquido">$0</th>
                    </tr>
                </table>
            </div>

        </div>

        <div id="campo_monto_fijo">
            <label>Monto fijo / mensual</label>
            <input type="number" name="monto_fijo" value="0" min="0">
        </div>

        <label>Horario</label>
        <textarea name="horario" rows="3"></textarea>

        <label>Estado</label>
        <select name="activo">
            <option value="1">Activo</option>
            <option value="0">Inactivo</option>
        </select>

        <label>Observación</label>
        <textarea name="observacion" rows="3"></textarea>

        <br><br>

        <button type="submit">Guardar</button>
        <a class="btn-secondary" href="personal.php">Cancelar</a>

    </form>

</div>

<script>
    const cargo = document.getElementById('cargo');
    const tipoPago = document.getElementById('tipo_pago');

    const profesorAsociado = document.getElementById('profesor_asociado');
    const camposContrato = document.getElementById('campos_contrato');
    const campoMontoFijo = document.getElementById('campo_monto_fijo');

    const sueldoBase = document.getElementById('sueldo_base');
    const gratificacionPorcentaje = document.getElementById('gratificacion_porcentaje');
    const afp = document.getElementById('afp_id');
    const saludPorcentaje = document.getElementById('salud_porcentaje');
    const cesantiaPorcentaje = document.getElementById('seguro_cesantia_porcentaje');
    const movilizacion = document.getElementById('movilizacion');
    const colacion = document.getElementById('colacion');

    function formatoCLP(valor) {
        return new Intl.NumberFormat('es-CL', {
            style: 'currency',
            currency: 'CLP',
            maximumFractionDigits: 0
        }).format(Math.round(valor || 0));
    }

    function actualizarResumenSueldo() {
        const base = parseFloat(sueldoBase.value) || 0;
        const gratPct = parseFloat(gratificacionPorcentaje.value) || 0;
        const saludPct = parseFloat(saludPorcentaje.value) || 0;
        const cesantiaPct = parseFloat(cesantiaPorcentaje.value) || 0;

        const mov = parseFloat(movilizacion.value) || 0;
        const col = parseFloat(colacion.value) || 0;
        const noImponible = mov + col;

        const afpOption = afp.options[afp.selectedIndex];
        const afpPct = parseFloat(afpOption.dataset.porcentaje) || 0;

        const gratificacion = base * (gratPct / 100);
        const imponible = base + gratificacion;

        const descuentoAfp = imponible * (afpPct / 100);
        const descuentoSalud = imponible * (saludPct / 100);
        const descuentoCesantia = imponible * (cesantiaPct / 100);

        const liquidoImponible = imponible - descuentoAfp - descuentoSalud - descuentoCesantia;
        const liquidoFinal = liquidoImponible + noImponible;

        document.getElementById('r_base').textContent = formatoCLP(base);
        document.getElementById('r_gratificacion').textContent = formatoCLP(gratificacion);
        document.getElementById('r_imponible').textContent = formatoCLP(imponible);

        document.getElementById('r_afp').textContent = '-' + formatoCLP(descuentoAfp);
        document.getElementById('r_salud').textContent = '-' + formatoCLP(descuentoSalud);
        document.getElementById('r_cesantia').textContent = '-' + formatoCLP(descuentoCesantia);

        document.getElementById('r_movilizacion').textContent = formatoCLP(mov);
        document.getElementById('r_colacion').textContent = formatoCLP(col);
        document.getElementById('r_no_imponible').textContent = formatoCLP(noImponible);

        document.getElementById('r_liquido').textContent = formatoCLP(liquidoFinal);
    }

    function actualizarFormulario() {
        if (cargo.value === 'profesor') {
            profesorAsociado.style.display = 'block';
        } else {
            profesorAsociado.style.display = 'none';
            profesorAsociado.querySelector('select').value = '';
        }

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

        actualizarResumenSueldo();
    }

    cargo.addEventListener('change', actualizarFormulario);
    tipoPago.addEventListener('change', actualizarFormulario);

    sueldoBase.addEventListener('input', actualizarResumenSueldo);
    gratificacionPorcentaje.addEventListener('input', actualizarResumenSueldo);
    afp.addEventListener('change', actualizarResumenSueldo);
    saludPorcentaje.addEventListener('input', actualizarResumenSueldo);
    cesantiaPorcentaje.addEventListener('input', actualizarResumenSueldo);
    movilizacion.addEventListener('input', actualizarResumenSueldo);
    colacion.addEventListener('input', actualizarResumenSueldo);

    actualizarFormulario();
</script>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>