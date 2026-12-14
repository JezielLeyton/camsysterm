<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">

    <h1>➕ Nueva AFP</h1>

    <form method="POST" action="afp.php">

        <input type="hidden" name="crear" value="1">

        <label>Nombre</label>
        <input
            type="text"
            name="nombre"
            required>

        <label>Porcentaje</label>
        <input
            type="number"
            name="porcentaje"
            step="0.01"
            min="0"
            required>

        <label>Estado</label>

        <select name="activa">
            <option value="1">Activa</option>
            <option value="0">Inactiva</option>
        </select>

        <br><br>

        <button class="btn" type="submit">
            Guardar
        </button>

        <a class="btn-secondary"
            href="afp.php">
            Cancelar
        </a>

    </form>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>