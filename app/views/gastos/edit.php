<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">

    <h1>✏️ Editar Gasto</h1>

    <form method="POST" action="gastos.php">

        <input type="hidden" name="actualizar" value="1">
        <input type="hidden" name="id" value="<?= (int) $gasto['id'] ?>">

        <label>Categoría</label><br>
        <select name="categoria_id" required>
            <option value="">Seleccione categoría</option>

            <?php foreach ($categorias as $cat): ?>
                <option
                    value="<?= (int) $cat['id'] ?>"
                    <?= (int) $cat['id'] === (int) $gasto['categoria_id'] ? 'selected' : '' ?>>
                    <?= e($cat['icono']) ?> <?= e($cat['nombre']) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <br><br>

        <label>Concepto</label><br>
        <input
            type="text"
            name="concepto"
            value="<?= e($gasto['concepto']) ?>"
            required>

        <br><br>

        <label>Monto</label><br>
        <input
            type="number"
            name="monto"
            value="<?= (int) $gasto['monto'] ?>"
            required
            min="1">

        <br><br>

        <label>Fecha</label><br>
        <input
            type="date"
            name="fecha"
            value="<?= e($gasto['fecha']) ?>"
            required>

        <br><br>

        <label>Método</label><br>
        <select name="metodo">

            <?php
            $metodos = ['efectivo', 'transferencia', 'debito', 'credito', 'cheque'];

            foreach ($metodos as $m):
            ?>

                <option
                    value="<?= e($m) ?>"
                    <?= $gasto['metodo'] === $m ? 'selected' : '' ?>>
                    <?= e(ucfirst($m)) ?>
                </option>

            <?php endforeach; ?>

        </select>

        <br><br>

        <label>Observación</label><br>
        <textarea
            name="observacion"
            rows="4"
            cols="40"><?= e($gasto['observacion']) ?></textarea>

        <br><br>

        <button class="btn" type="submit">
            Actualizar
        </button>

        <a class="btn-danger" href="gastos.php">
            Cancelar
        </a>

    </form>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>