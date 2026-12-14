<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">

    <h1>➕ Nueva Categoría de Gastos</h1>


    <form method="POST" action="categorias_gastos.php">

        <input type="hidden" name="crear" value="1">

        <?= input([
            'name' => 'nombre',
            'label' => 'Nombre',
            'maxlength' => 60,
            'required' => true,
            'autofocus' => true,
            'help' => 'El nombre debe ser único.'
        ]) ?>

        <?= input([
            'type' => 'color',
            'name' => 'color',
            'label' => 'Color',
            'value' => '#3B82F6',
            'required' => true
        ]) ?>

        <?= input([
            'name' => 'icono',
            'label' => 'Ícono',
            'maxlength' => 50,
            'value' => '📁',
            'help' => 'Puedes usar un emoji por ahora.'
        ]) ?>

        <div class="actions">

            <button class="btn" type="submit">
                Guardar
            </button>

            <a class="btn-secondary" href="categorias_gastos.php">
                Cancelar
            </a>

        </div>

    </form>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>