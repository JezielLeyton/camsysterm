<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">
    <h1>✏️ Editar Clase</h1>

    <form method="POST" action="clases.php">

        <input type="hidden" name="actualizar" value="1">
        <input type="hidden" name="id" value="<?= (int) $clase['id'] ?>">

        <label>Tipo</label><br>
        <select name="tipo">
            <option value="individual" <?= $clase['tipo'] === 'individual' ? 'selected' : '' ?>>
                Individual
            </option>
            <option value="grupal" <?= $clase['tipo'] === 'grupal' ? 'selected' : '' ?>>
                Grupal
            </option>
        </select>

        <br><br>

        <label>Especialidad</label><br>
        <select name="especialidad_id" required>
            <?php while ($esp = $especialidades->fetch(PDO::FETCH_ASSOC)): ?>
                <option value="<?= (int) $esp['id'] ?>"
                    <?= (int) $esp['id'] === (int) $clase['especialidad_id'] ? 'selected' : '' ?>>
                    <?= e($esp['nombre']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <br><br>

        <label>Profesor</label><br>
        <select name="profesor_id" required>
            <?php while ($p = $profesores->fetch(PDO::FETCH_ASSOC)): ?>
                <option value="<?= (int) $p['id'] ?>"
                    <?= (int) $p['id'] === (int) $clase['profesor_id'] ? 'selected' : '' ?>>
                    <?= e($p['nombre']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <br><br>

        <label>Sala</label><br>
        <select name="sala_id" required>
            <?php while ($s = $salas->fetch(PDO::FETCH_ASSOC)): ?>
                <option value="<?= (int) $s['id'] ?>"
                    <?= (int) $s['id'] === (int) $clase['sala_id'] ? 'selected' : '' ?>>
                    <?= e($s['nombre']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <br><br>

        <label>Día</label><br>
        <select name="dia_semana" required>
            <?php while ($dia = $dias->fetch(PDO::FETCH_ASSOC)): ?>
                <option value="<?= e($dia['nombre']) ?>"
                    <?= $clase['dia_semana'] === $dia['nombre'] ? 'selected' : '' ?>>
                    <?= e(ucfirst($dia['nombre'])) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <br><br>

        <label>Hora inicio</label><br>
        <input type="time" name="hora_inicio" value="<?= e($clase['hora_inicio']) ?>" required>

        <br><br>

        <label>Hora fin</label><br>
        <input type="time" name="hora_fin" value="<?= e($clase['hora_fin']) ?>" required>

        <br><br>

        <button class="btn" type="submit">Actualizar</button>
        <a class="btn-secondary" href="clases.php">Cancelar</a>
    </form>

    <br>
    <hr>

    <h2>👥 Alumnos de la Clase</h2>

    <form method="POST" action="clases.php">

        <input type="hidden" name="asignar_alumno" value="1">
        <input type="hidden" name="clase_id" value="<?= (int) $clase['id'] ?>">

        <select name="alumno_id">
            <?php
            $todos = $controller->listarAlumnos();
            while ($a = $todos->fetch(PDO::FETCH_ASSOC)) :
            ?>
                <option value="<?= (int) $a['id'] ?>">
                    <?= e($a['nombre']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <button class="btn" type="submit">Agregar</button>
    </form>

    <br>

    <ul>
        <?php
        $alumnosClase = $controller->alumnosPorClase((int) $clase['id']);

        foreach ($alumnosClase as $a):
        ?>
            <li>
                <?= e($a['nombre']) ?>
                <a href="clases.php?editar=<?= (int) $clase['id'] ?>&clase=<?= (int) $clase['id'] ?>&quitar_alumno=<?= (int) $a['id'] ?>">
                    ❌ Quitar
                </a>
            </li>
        <?php endforeach; ?>
    </ul>

    <a class="btn-secondary" href="clases.php">⬅ Volver</a>
</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>