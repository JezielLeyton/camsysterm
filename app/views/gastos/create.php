<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>
<div class="panel">

    <h1>➕ Nuevo Gasto</h1>

    <form method="POST" action="gastos.php">

        <input type="hidden" name="crear" value="1">

        <label>Categoría</label><br>
        <select name="categoria_id" required>
            <option value="">Seleccione categoría</option>
            <?php foreach ($categorias as $cat): ?>
                <option value="<?= $cat['id'] ?>">
                    <?= $cat['icono'] ?> <?= $cat['nombre'] ?>
                </option>
            <?php endforeach; ?>
        </select>

        <br><br>

        <label>Concepto</label><br>
        <input type="text" name="concepto" required>

        <br><br>

        <label>Monto</label><br>
        <input type="number" name="monto" required min="1">

        <br><br>

        <label>Fecha</label><br>
        <input type="date" name="fecha" value="<?= date('Y-m-d') ?>" required>

        <br><br>

        <label>Método</label><br>
        <select name="metodo">
            <option value="efectivo">Efectivo</option>
            <option value="transferencia" selected>Transferencia</option>
            <option value="debito">Débito</option>
            <option value="credito">Crédito</option>
            <option value="cheque">Cheque</option>
        </select>

        <br><br>

        <label>Observación</label><br>
        <textarea name="observacion" rows="4" cols="40"></textarea>

        <br><br>

        <button class="btn" type="submit">Guardar</button>
        <a class="btn-secondary" href="gastos.php">Cancelar</a>

    </form>
</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>