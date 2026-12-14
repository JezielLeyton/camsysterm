<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">
    <h1>🎵 Clases</h1>

    <a class="btn" href="clases.php?crear=1">➕ Nueva Clase</a>

    <br><br>

    <form method="GET" action="clases.php" class="filtros">

        <label>Profesor</label>
        <select name="profesor_id">
            <option value="">Todos</option>

            <?php foreach ($profesoresFiltro as $p): ?>
                <option value="<?= (int) $p['id'] ?>"
                    <?= (($_GET['profesor_id'] ?? '') == $p['id']) ? 'selected' : '' ?>>
                    <?= e($p['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Especialidad</label>
        <select name="especialidad_id">
            <option value="">Todas</option>

            <?php foreach ($especialidadesFiltro as $e): ?>
                <option value="<?= (int) $e['id'] ?>"
                    <?= (($_GET['especialidad_id'] ?? '') == $e['id']) ? 'selected' : '' ?>>
                    <?= e($e['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button class="btn" type="submit">Filtrar</button>
        <a class="btn-secondary" href="clases.php">Limpiar</a>

    </form>

    <br>

    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Profesor</th>
            <th>Sala</th>
            <th>Día</th>
            <th>Hora</th>
            <th>Modalidad</th>
            <th>Tipo</th>
            <th>Acciones</th>
        </tr>

        <?php while ($c = $clases->fetch(PDO::FETCH_ASSOC)) : ?>
            <tr>
                <td><?= (int) $c['id'] ?></td>
                <td><?= e($c['profesor']) ?></td>
                <td><?= e($c['sala']) ?></td>
                <td><?= e($c['dia_semana']) ?></td>
                <td><?= e($c['hora_inicio']) ?> - <?= e($c['hora_fin']) ?></td>
                <td><?= e($c['tipo']) ?></td>
                <td><?= e($c['especialidad']) ?></td>
                <td>
                    <a href="clases.php?editar=<?= (int) $c['id'] ?>">Editar</a> |
                    <a href="clases.php?eliminar=<?= (int) $c['id'] ?>"
                        onclick="return confirm('¿Eliminar esta clase?')">
                        Eliminar
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>

    </table>

    <?php
    $baseUrl = 'clases.php';
    require __DIR__ . '/../components/paginacion.php';
    ?>
</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>