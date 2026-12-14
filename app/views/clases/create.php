<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">

    <h1>➕ Nueva Clase</h1>

    <form method="POST" action="clases.php">

        <input type="hidden" name="crear" value="1">

        <label>Especialidad</label><br>
        <select name="especialidad_id" id="especialidad" required>
            <option value="">Seleccione...</option>
            <?php while ($esp = $especialidades->fetch(PDO::FETCH_ASSOC)): ?>
                <option value="<?= (int) $esp['id'] ?>">
                    <?= e($esp['nombre']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <br><br>

        <label>Profesor</label><br>
        <select name="profesor_id" id="profesor" required>
            <option value="">Seleccione especialidad</option>
        </select>

        <br><br>

        <label>Tipo</label><br>
        <select name="tipo" id="tipo">
            <option value="individual">Individual</option>
            <option value="grupal">Grupal</option>
        </select>

        <br><br>

        <label>Sala</label><br>
        <select name="sala_id" required>
            <?php while ($sala = $salas->fetch(PDO::FETCH_ASSOC)): ?>
                <option value="<?= (int) $sala['id'] ?>">
                    <?= e($sala['nombre']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <br><br>

        <label>Día</label><br>
        <select name="dia_semana" required>
            <option value="">Seleccione día</option>

            <?php while ($dia = $dias->fetch(PDO::FETCH_ASSOC)): ?>
                <option value="<?= e($dia['nombre']) ?>">
                    <?= e(ucfirst($dia['nombre'])) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <br><br>

        <label>Hora inicio</label><br>
        <input type="time" name="hora_inicio" required>

        <br><br>

        <label>Hora fin</label><br>
        <input type="time" name="hora_fin" required>

        <br><br>

        <button class="btn" type="submit">Guardar</button>
        <a class="btn-secondary" href="clases.php">Cancelar</a>

    </form>
</div>

<script>
    document.getElementById('especialidad').addEventListener('change', function() {
        const id = this.value;
        const select = document.getElementById('profesor');

        select.innerHTML = '<option value="">Cargando...</option>';

        if (!id) {
            select.innerHTML = '<option value="">Seleccione especialidad</option>';
            return;
        }

        fetch('clases.php?ajax_profesores=1&especialidad_id=' + id)
            .then(res => res.json())
            .then(data => {
                select.innerHTML = '';

                if (data.length === 0) {
                    select.innerHTML = '<option value="">No hay profesores</option>';
                    return;
                }

                select.innerHTML = '<option value="">Seleccione profesor</option>';

                data.forEach(p => {
                    const opt = document.createElement('option');
                    opt.value = p.id;
                    opt.textContent = p.nombre;
                    select.appendChild(opt);
                });
            });
    });
</script>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>