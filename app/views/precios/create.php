<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>
<div class="panel">
    <h1>➕ Nuevo Precio</h1>

    <form method="POST" action="precios.php">

        <input type="hidden" name="crear" value="1">

        <label>Tipo</label><br>
        <select name="tipo" id="tipo">
            <option value="individual">Individual</option>
            <option value="grupal">Grupal</option>
            <option value="matricula">Matrícula</option>
        </select>

        <br><br>

        <div id="frecuenciaDiv">
            <label>Frecuencia (veces por semana)</label><br>
            <input type="number" name="frecuencia">
        </div>

        <br>

        <label>Precio</label><br>
        <input type="number" name="precio">

        <br><br>

        <button class="btn" type="submit">Guardar</button>

    </form>
</div>
<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>

<script>
    document.getElementById('tipo').addEventListener('change', function() {
        let div = document.getElementById('frecuenciaDiv');
        div.style.display = this.value === 'matricula' ? 'none' : 'block';
    });
</script>