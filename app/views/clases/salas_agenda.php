<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">

    <h1>🏫 Horario por Sala</h1>

    <select id="sala">
        <option value="">Seleccione sala</option>
        <?php while ($s = $salas->fetch(PDO::FETCH_ASSOC)): ?>
            <option value="<?= (int) $s['id'] ?>">
                <?= e($s['nombre']) ?>
            </option>
        <?php endwhile; ?>
    </select>

    <br><br>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Día</th>
                <th>Inicio</th>
                <th>Fin</th>
                <th>Tipo</th>
                <th>Profesor</th>
                <th>Especialidad</th>
            </tr>
        </thead>

        <tbody id="resultado">
            <tr>
                <td colspan="6">Seleccione una sala</td>
            </tr>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>

<script>
    const select = document.getElementById('sala');
    const tbody = document.getElementById('resultado');

    function limpiarTabla(mensaje) {
        tbody.innerHTML = '';
        const tr = document.createElement('tr');
        const td = document.createElement('td');
        td.colSpan = 6;
        td.textContent = mensaje;
        tr.appendChild(td);
        tbody.appendChild(tr);
    }

    function agregarCelda(tr, texto) {
        const td = document.createElement('td');
        td.textContent = texto ?? '';
        tr.appendChild(td);
    }

    select.addEventListener('change', async function() {
        const id = parseInt(this.value, 10);

        if (!id) {
            limpiarTabla('Seleccione una sala');
            return;
        }

        try {
            const res = await fetch('/clases.php?sala_horario=' + encodeURIComponent(id));
            const data = await res.json();

            if (!Array.isArray(data) || data.length === 0) {
                limpiarTabla('Sin clases');
                return;
            }

            tbody.innerHTML = '';

            data.forEach(c => {
                const tr = document.createElement('tr');

                agregarCelda(tr, c.dia_semana);
                agregarCelda(tr, c.hora_inicio);
                agregarCelda(tr, c.hora_fin);
                agregarCelda(tr, c.tipo);
                agregarCelda(tr, c.profesor);
                agregarCelda(tr, c.especialidad);

                tbody.appendChild(tr);
            });

        } catch (e) {
            console.error(e);
            limpiarTabla('Error cargando datos');
        }
    });
</script>