<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">
    <h1>⚙️ Configuración de Remuneraciones</h1>

    <form method="POST" action="configuracion_remuneraciones.php">
        <input type="hidden" name="actualizar" value="1">

        <label>Valor hora clase</label>
        <input
            type="number"
            name="valor_hora_clase"
            value="<?= (int) $config['valor_hora_clase'] ?>"
            min="0"
            required>

        <label>Retención honorarios (%)</label>
        <input
            type="number"
            step="0.01"
            name="retencion_honorarios_porcentaje"
            value="<?= e($config['retencion_honorarios_porcentaje']) ?>"
            min="0"
            required>

        <br><br>

        <button class="btn" type="submit">Guardar cambios</button>
    </form>
</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>