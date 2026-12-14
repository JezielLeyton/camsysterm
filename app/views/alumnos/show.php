<?php

declare(strict_types=1);

$pageTitle = 'Reparto del día';

$mensaje = $_GET['mensaje'] ?? '';

$mensajes = [
    'pedido_creado' => 'Pedido agregado correctamente.',
    'pedido_actualizado' => 'Pedido actualizado correctamente.',
    'pedido_entregado' => 'Pedido marcado como entregado.',
    'pedido_no_entregado' => 'Pedido marcado como no entregado.',
    'pedido_pendiente' => 'Pedido regresado a pendiente.',
    'pedido_eliminado' => 'Pedido eliminado correctamente.',
    'estado_reparto_actualizado' => 'Estado del reparto actualizado.',
];

$jornadaTexto = $reparto['jornada'] === 'manana'
    ? 'Mañana'
    : 'Tarde';

$estadoRepartoTexto = match ($reparto['estado']) {
    'preparando' => 'Preparando',
    'en_ruta' => 'En ruta',
    'finalizado' => 'Finalizado',
    default => ucfirst((string) $reparto['estado']),
};

$estadoRepartoClase = match ($reparto['estado']) {
    'preparando' => 'text-bg-warning',
    'en_ruta' => 'text-bg-primary',
    'finalizado' => 'text-bg-success',
    default => 'text-bg-secondary',
};

$totalPedidos = (int) ($resumen['total_pedidos'] ?? 0);
$totalPendientes = (int) ($resumen['pendientes'] ?? 0);
$totalEntregados = (int) ($resumen['entregados'] ?? 0);
$totalNoEntregados = (int) ($resumen['no_entregados'] ?? 0);

$totalGrandes = (int) ($resumen['cilindros_grandes'] ?? 0);
$totalChicos = (int) ($resumen['cilindros_chicos'] ?? 0);
$totalNariceras = (int) ($resumen['nariceras'] ?? 0);
$totalCanulas = (int) ($resumen['canulas'] ?? 0);
$totalAgua = (int) ($resumen['agua'] ?? 0);

require __DIR__ . '/../layouts/header.php';
?>

<section class="mb-4">

    <div class="d-flex justify-content-between align-items-start gap-3 mb-3">

        <div>
            <p class="text-secondary mb-1">
                <?= e(
                    date(
                        'd/m/Y',
                        strtotime($reparto['fecha'])
                    )
                ) ?>
            </p>

            <h2 class="h3 mb-2">
                Reparto de <?= e($jornadaTexto) ?>
            </h2>

            <span class="badge <?= e($estadoRepartoClase) ?>">
                <?= e($estadoRepartoTexto) ?>
            </span>
        </div>

        <?php if ($reparto['estado'] === 'preparando'): ?>
            <a
                href="/pedidos/crear?reparto_id=<?= (int) $reparto['id'] ?>"
                class="btn btn-primary flex-shrink-0">
                + Pedido
            </a>
        <?php endif; ?>

    </div>

    <div class="d-flex flex-wrap gap-2">

        <a
            href="/repartos?jornada=manana"
            class="btn <?= $reparto['jornada'] === 'manana'
                            ? 'btn-primary'
                            : 'btn-outline-primary' ?>">
            Mañana
        </a>

        <a
            href="/repartos?jornada=tarde"
            class="btn <?= $reparto['jornada'] === 'tarde'
                            ? 'btn-primary'
                            : 'btn-outline-primary' ?>">
            Tarde
        </a>

        <a
            href="/pacientes"
            class="btn btn-outline-secondary">
            Pacientes
        </a>

    </div>

</section>

<?php if (isset($mensajes[$mensaje])): ?>

    <div
        class="alert alert-success alert-dismissible fade show"
        role="alert">
        <?= e($mensajes[$mensaje]) ?>

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert"
            aria-label="Cerrar"></button>
    </div>

<?php endif; ?>

<section class="mb-4">

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">

                <div>
                    <h3 class="h5 mb-1">
                        Estado del reparto
                    </h3>

                    <p class="text-secondary mb-0">
                        Controla el avance de esta jornada.
                    </p>
                </div>

                <div>

                    <?php if ($reparto['estado'] === 'preparando'): ?>

                        <form
                            action="/repartos/estado"
                            method="POST"
                            onsubmit="return confirm('¿Confirmas que el repartidor comenzará la ruta?');">

                            <input
                                type="hidden"
                                name="reparto_id"
                                value="<?= (int) $reparto['id'] ?>">

                            <input
                                type="hidden"
                                name="estado"
                                value="en_ruta">

                            <button
                                type="submit"
                                class="btn btn-primary">
                                Iniciar ruta
                            </button>

                        </form>

                    <?php elseif ($reparto['estado'] === 'en_ruta'): ?>

                        <div class="d-flex flex-wrap gap-2">

                            <form
                                action="/repartos/estado"
                                method="POST"
                                onsubmit="return confirm('¿Deseas volver el reparto al estado preparando?');">

                                <input
                                    type="hidden"
                                    name="reparto_id"
                                    value="<?= (int) $reparto['id'] ?>">

                                <input
                                    type="hidden"
                                    name="estado"
                                    value="preparando">

                                <button
                                    type="submit"
                                    class="btn btn-outline-secondary">
                                    Volver a preparando
                                </button>

                            </form>

                            <form
                                action="/repartos/estado"
                                method="POST"
                                onsubmit="return confirm('¿Confirmas que el reparto está terminado? Esta acción no se puede deshacer.');">

                                <input
                                    type="hidden"
                                    name="reparto_id"
                                    value="<?= (int) $reparto['id'] ?>">

                                <input
                                    type="hidden"
                                    name="estado"
                                    value="finalizado">

                                <button
                                    type="submit"
                                    class="btn btn-success">
                                    Finalizar reparto
                                </button>

                            </form>

                        </div>

                    <?php else: ?>

                        <div class="alert alert-success mb-0">
                            Este reparto se encuentra finalizado.
                        </div>

                    <?php endif; ?>

                </div>

            </div>

        </div>
    </div>

</section>

<section class="mb-4">

    <h3 class="h5 mb-3">
        Resumen de la jornada
    </h3>

    <div class="row g-3">

        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">

                    <div class="display-6 fw-bold">
                        <?= $totalPedidos ?>
                    </div>

                    <div class="text-secondary">
                        Pedidos
                    </div>

                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">

                    <div class="display-6 fw-bold text-warning">
                        <?= $totalPendientes ?>
                    </div>

                    <div class="text-secondary">
                        Pendientes
                    </div>

                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">

                    <div class="display-6 fw-bold text-success">
                        <?= $totalEntregados ?>
                    </div>

                    <div class="text-secondary">
                        Entregados
                    </div>

                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">

                    <div class="display-6 fw-bold text-danger">
                        <?= $totalNoEntregados ?>
                    </div>

                    <div class="text-secondary">
                        No entregados
                    </div>

                </div>
            </div>
        </div>

    </div>

</section>

<section class="mb-4">

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <h3 class="h5 mb-3">
                Carga total
            </h3>

            <div class="row g-3 text-center">

                <div class="col-6 col-md">
                    <div class="fw-bold fs-4">
                        <?= $totalGrandes ?>
                    </div>

                    <small class="text-secondary">
                        Cilindros grandes
                    </small>
                </div>

                <div class="col-6 col-md">
                    <div class="fw-bold fs-4">
                        <?= $totalChicos ?>
                    </div>

                    <small class="text-secondary">
                        Cilindros chicos
                    </small>
                </div>

                <div class="col-4 col-md">
                    <div class="fw-bold fs-4">
                        <?= $totalNariceras ?>
                    </div>

                    <small class="text-secondary">
                        Nariceras
                    </small>
                </div>

                <div class="col-4 col-md">
                    <div class="fw-bold fs-4">
                        <?= $totalCanulas ?>
                    </div>

                    <small class="text-secondary">
                        Cánulas
                    </small>
                </div>

                <div class="col-4 col-md">
                    <div class="fw-bold fs-4">
                        <?= $totalAgua ?>
                    </div>

                    <small class="text-secondary">
                        Agua
                    </small>
                </div>

            </div>

        </div>
    </div>

</section>

<section>

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h3 class="h5 mb-0">
            Pedidos de la jornada
        </h3>

        <span class="text-secondary">
            <?= $totalPedidos ?>
            <?= $totalPedidos === 1 ? 'pedido' : 'pedidos' ?>
        </span>

    </div>

    <?php if ($pedidos === []): ?>

        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">

                <h4 class="h5">
                    Todavía no hay pedidos
                </h4>

                <p class="text-secondary">
                    Agrega los pacientes que deben recibir una entrega
                    durante esta jornada.
                </p>

                <?php if ($reparto['estado'] === 'preparando'): ?>
                    <a
                        href="/pedidos/crear?reparto_id=<?= (int) $reparto['id'] ?>"
                        class="btn btn-primary">
                        Agregar primer pedido
                    </a>
                <?php endif; ?>

            </div>
        </div>

    <?php else: ?>

        <div class="d-grid gap-3">

            <?php foreach ($pedidos as $pedido): ?>

                <?php
                $estadoPedidoTexto = match ($pedido['estado']) {
                    'pendiente' => 'Pendiente',
                    'entregado' => 'Entregado',
                    'no_entregado' => 'No entregado',
                    default => ucfirst((string) $pedido['estado']),
                };

                $estadoPedidoClase = match ($pedido['estado']) {
                    'pendiente' => 'text-bg-warning',
                    'entregado' => 'text-bg-success',
                    'no_entregado' => 'text-bg-danger',
                    default => 'text-bg-secondary',
                };

                $cardClass = match ($pedido['estado']) {
                    'entregado' => 'border-success',
                    'no_entregado' => 'border-danger',
                    default => 'border-0',
                };

                $mapsQuery = urlencode(
                    (string) $pedido['direccion']
                );

                $telefonoLimpio = preg_replace(
                    '/[^0-9+]/',
                    '',
                    (string) ($pedido['telefono'] ?? '')
                );
                ?>

                <article
                    class="card shadow-sm <?= e($cardClass) ?>"
                    data-pedido-id="<?= (int) $pedido['id'] ?>">
                    <div class="card-body">

                        <div class="mb-3">

                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">

                                <span class="badge text-bg-dark">
                                    #<?= (int) $pedido['orden_ruta'] ?>
                                </span>

                                <span class="badge <?= e($estadoPedidoClase) ?>">
                                    <?= e($estadoPedidoTexto) ?>
                                </span>

                                <span class="badge text-bg-light border">
                                    <?= $pedido['tipo_equipo'] === 'contenedor'
                                        ? 'Contenedor'
                                        : 'Cilindro' ?>
                                </span>

                            </div>

                            <h4 class="h5 mb-0">
                                <?= e($pedido['paciente_nombre']) ?>
                            </h4>

                        </div>

                        <div class="mb-3">

                            <div class="mb-2">
                                <strong>Dirección</strong>

                                <div>
                                    <?= e($pedido['direccion']) ?>
                                </div>
                            </div>

                            <?php if (!empty($pedido['referencia'])): ?>

                                <div class="mb-2 text-secondary">
                                    <strong>Referencia</strong>

                                    <div>
                                        <?= e($pedido['referencia']) ?>
                                    </div>
                                </div>

                            <?php endif; ?>

                            <?php if (!empty($pedido['telefono'])): ?>

                                <div class="mb-2">
                                    <strong>Teléfono</strong>

                                    <div>
                                        <a
                                            href="tel:<?= e($telefonoLimpio) ?>"
                                            class="text-decoration-none">
                                            <?= e($pedido['telefono']) ?>
                                        </a>
                                    </div>
                                </div>

                            <?php endif; ?>

                        </div>

                        <div class="bg-light rounded-3 p-3 mb-3">

                            <strong class="d-block mb-2">
                                Entrega
                            </strong>

                            <div class="d-flex flex-wrap gap-2">

                                <?php if ((int) $pedido['cilindros_grandes'] > 0): ?>

                                    <span class="badge text-bg-primary fs-6">
                                        Grandes:
                                        <?= (int) $pedido['cilindros_grandes'] ?>
                                    </span>

                                <?php endif; ?>

                                <?php if ((int) $pedido['cilindros_chicos'] > 0): ?>

                                    <span class="badge text-bg-info fs-6">
                                        Chicos:
                                        <?= (int) $pedido['cilindros_chicos'] ?>
                                    </span>

                                <?php endif; ?>

                                <?php if ((int) $pedido['nariceras'] > 0): ?>

                                    <span class="badge text-bg-secondary fs-6">
                                        Nariceras:
                                        <?= (int) $pedido['nariceras'] ?>
                                    </span>

                                <?php endif; ?>

                                <?php if ((int) $pedido['canulas'] > 0): ?>

                                    <span class="badge text-bg-secondary fs-6">
                                        Cánulas:
                                        <?= (int) $pedido['canulas'] ?>
                                    </span>

                                <?php endif; ?>

                                <?php if ((int) $pedido['agua'] > 0): ?>

                                    <span class="badge text-bg-secondary fs-6">
                                        Agua:
                                        <?= (int) $pedido['agua'] ?>
                                    </span>

                                <?php endif; ?>

                            </div>

                        </div>

                        <?php if (!empty($pedido['paciente_observaciones'])): ?>

                            <div class="alert alert-warning py-2 mb-3">

                                <strong>
                                    Observación permanente
                                </strong>

                                <div>
                                    <?= nl2br(
                                        e($pedido['paciente_observaciones'])
                                    ) ?>
                                </div>

                            </div>

                        <?php endif; ?>

                        <?php if (!empty($pedido['observaciones'])): ?>

                            <div class="alert alert-info py-2 mb-3">

                                <strong>
                                    Observación del pedido
                                </strong>

                                <div>
                                    <?= nl2br(
                                        e($pedido['observaciones'])
                                    ) ?>
                                </div>

                            </div>

                        <?php endif; ?>

                        <?php if (
                            $pedido['estado'] === 'entregado'
                            && !empty($pedido['entregado_en'])
                        ): ?>

                            <div class="text-success small mb-3">
                                Entregado a las
                                <?= e(
                                    date(
                                        'H:i',
                                        strtotime($pedido['entregado_en'])
                                    )
                                ) ?>
                            </div>

                        <?php endif; ?>

                        <div class="pedido-actions">

                            <div class="d-grid gap-2 d-sm-flex mb-3">

                                <?php if (!empty($pedido['telefono'])): ?>

                                    <a
                                        href="tel:<?= e($telefonoLimpio) ?>"
                                        class="btn btn-outline-success flex-fill">
                                        Llamar
                                    </a>

                                <?php endif; ?>

                                <a
                                    href="https://www.google.com/maps/search/?api=1&query=<?= e($mapsQuery) ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="btn btn-outline-primary flex-fill">
                                    Abrir Maps
                                </a>

                            </div>

                            <?php if ($reparto['estado'] === 'en_ruta'): ?>

                                <?php if ($pedido['estado'] === 'pendiente'): ?>

                                    <div class="d-grid gap-2">

                                        <form
                                            action="/pedidos/estado"
                                            method="POST">

                                            <input
                                                type="hidden"
                                                name="pedido_id"
                                                value="<?= (int) $pedido['id'] ?>">

                                            <input
                                                type="hidden"
                                                name="estado"
                                                value="entregado">

                                            <button
                                                type="submit"
                                                class="btn btn-success btn-lg w-100">
                                                Marcar como entregado
                                            </button>

                                        </form>

                                        <form
                                            action="/pedidos/estado"
                                            method="POST"
                                            onsubmit="return confirm('¿Confirmas que este pedido no fue entregado?');">

                                            <input
                                                type="hidden"
                                                name="pedido_id"
                                                value="<?= (int) $pedido['id'] ?>">

                                            <input
                                                type="hidden"
                                                name="estado"
                                                value="no_entregado">

                                            <button
                                                type="submit"
                                                class="btn btn-outline-danger w-100">
                                                No entregado
                                            </button>

                                        </form>

                                    </div>

                                <?php else: ?>

                                    <form
                                        action="/pedidos/estado"
                                        method="POST"
                                        onsubmit="return confirm('¿Deseas volver este pedido a pendiente?');">

                                        <input
                                            type="hidden"
                                            name="pedido_id"
                                            value="<?= (int) $pedido['id'] ?>">

                                        <input
                                            type="hidden"
                                            name="estado"
                                            value="pendiente">

                                        <button
                                            type="submit"
                                            class="btn btn-outline-secondary w-100">
                                            Volver a pendiente
                                        </button>

                                    </form>

                                <?php endif; ?>

                            <?php elseif (
                                $reparto['estado'] === 'preparando'
                                && $pedido['estado'] === 'pendiente'
                            ): ?>

                                <div class="d-grid gap-2">

                                    <a
                                        href="/pedidos/editar?id=<?= (int) $pedido['id'] ?>"
                                        class="btn btn-outline-dark">
                                        Editar pedido
                                    </a>

                                    <form
                                        action="/pedidos/eliminar"
                                        method="POST"
                                        onsubmit="return confirm('¿Estás seguro de eliminar este pedido? Esta acción no se puede deshacer.');">

                                        <input
                                            type="hidden"
                                            name="pedido_id"
                                            value="<?= (int) $pedido['id'] ?>">

                                        <button
                                            type="submit"
                                            class="btn btn-outline-danger w-100">
                                            Eliminar pedido
                                        </button>

                                    </form>

                                </div>

                            <?php endif; ?>

                        </div>

                    </div>
                </article>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</section>


<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>