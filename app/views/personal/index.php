<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">

    <h1>👥 Personal</h1>

    <a class="btn" href="personal.php?crear=1">➕ Nuevo personal</a>

    <hr>

    <div class="filtros">
        <form method="GET" action="personal.php">

            <input
                type="text"
                name="busqueda"
                placeholder="Buscar por nombre"
                value="<?= e($_GET['busqueda'] ?? '') ?>">

            <select name="cargo">
                <option value="">Todos los cargos</option>
                <option value="profesor" <?= ($_GET['cargo'] ?? '') === 'profesor' ? 'selected' : '' ?>>Profesor</option>
                <option value="secretaria" <?= ($_GET['cargo'] ?? '') === 'secretaria' ? 'selected' : '' ?>>Secretaria</option>
                <option value="marketing" <?= ($_GET['cargo'] ?? '') === 'marketing' ? 'selected' : '' ?>>Marketing</option>
                <option value="administracion" <?= ($_GET['cargo'] ?? '') === 'administracion' ? 'selected' : '' ?>>Administración</option>
                <option value="otro" <?= ($_GET['cargo'] ?? '') === 'otro' ? 'selected' : '' ?>>Otro</option>
            </select>

            <select name="activo">
                <option value="">Todos</option>
                <option value="1" <?= ($_GET['activo'] ?? '') === '1' ? 'selected' : '' ?>>Activos</option>
                <option value="0" <?= ($_GET['activo'] ?? '') === '0' ? 'selected' : '' ?>>Inactivos</option>
            </select>

            <button type="submit">Filtrar</button>
            <a class="btn-secondary" href="personal.php">Limpiar</a>

        </form>
    </div>

    <table>
        <tr>
            <th>Nombre</th>
            <th>RUT</th>
            <th>Cargo</th>
            <th>Tipo pago</th>
            <th>AFP</th>
            <th>Sueldo base</th>
            <th>Imponible</th>
            <th>Líquido</th>
            <th>Monto fijo</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>

        <?php while ($p = $personas->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <td><?= e($p['nombre']) ?></td>
                <td><?= e($p['rut']) ?></td>
                <td><?= e(ucfirst($p['cargo'])) ?></td>
                <td><?= e(str_replace('_', ' ', ucfirst($p['tipo_pago']))) ?></td>

                <td>
                    <?= !empty($p['afp_nombre'])
                        ? e($p['afp_nombre']) . ' (' . e($p['afp_porcentaje']) . '%)'
                        : '-' ?>
                </td>

                <td>$<?= number_format((int) $p['sueldo_base'], 0, ',', '.') ?></td>
                <td>$<?= number_format((int) $p['imponible_contrato'], 0, ',', '.') ?></td>
                <td>$<?= number_format((int) $p['liquido_contrato'], 0, ',', '.') ?></td>
                <td>$<?= number_format((int) $p['monto_fijo'], 0, ',', '.') ?></td>

                <td><?= (int) $p['activo'] ? '🟢 Activo' : '🔴 Inactivo' ?></td>

                <td>
                    <a class="btn-secondary" href="personal.php?editar=<?= (int) $p['id'] ?>">Editar</a>

                    <a class="btn-danger"
                        href="personal.php?eliminar=<?= (int) $p['id'] ?>"
                        onclick="return confirm('¿Eliminar este registro?')">
                        Eliminar
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>

    <?php
    $baseUrl = 'personal.php';
    require __DIR__ . '/../components/paginacion.php';
    ?>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>