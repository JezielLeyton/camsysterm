<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">
    <h1>💲 Lista de Precios</h1>

    <a class="btn" href="precios.php?crear=1">➕ Nuevo Precio</a>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Tipo</th>
            <th>Frecuencia</th>
            <th>Precio</th>
            <th>Acciones</th>
        </tr>

        <?php while ($p = $precios->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <td><?= (int) $p['id'] ?></td>
                <td><?= e($p['tipo']) ?></td>
                <td><?= e($p['frecuencia'] ?? '-') ?></td>
                <td>$<?= number_format((int) $p['precio'], 0, ',', '.') ?></td>
                <td>
                    <a class="btn-secondary" href="precios.php?editar=<?= (int) $p['id'] ?>">✏️</a>
                    <a class="btn-danger"
                        href="precios.php?eliminar=<?= (int) $p['id'] ?>"
                        onclick="return confirm('¿Eliminar este precio?')">
                        🗑
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>