<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>
<div class="panel">
    <h1>✏️ Editar Precio</h1>

    <form method="POST" action="precios.php">

        <input type="hidden" name="actualizar" value="1">
        <input type="hidden" name="id" value="<?= $precio['id'] ?>">

        <label>Tipo</label><br>
        <select name="tipo" id="tipo">
            <option value="individual" <?= $precio['tipo'] == 'individual' ? 'selected' : '' ?>>Individual</option>
            <option value="grupal" <?= $precio['tipo'] == 'grupal' ? 'selected' : '' ?>>Grupal</option>
            <option value="matricula" <?= $precio['tipo'] == 'matricula' ? 'selected' : '' ?>>Matrícula</option>
        </select>

        <br><br>

        <div id="frecuenciaDiv">
            <label>Frecuencia</label><br>
            <input type="number" name="frecuencia" value="<?= $precio['frecuencia'] ?>">
        </div>

        <br>

        <label>Precio</label><br>
        <input type="number" name="precio" value="<?= $precio['precio'] ?>">

        <br><br>

        <button class="btn" type="submit">Actualizar</button>

    </form>
</div>
<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>
<script>
    function toggle() {
        let tipo = document.getElementById('tipo').value;
        document.getElementById('frecuenciaDiv').style.display =
            tipo === 'matricula' ? 'none' : 'block';
    }

    document.getElementById('tipo').addEventListener('change', toggle);
    toggle();
</script>