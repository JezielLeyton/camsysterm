<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<link rel="stylesheet" href="/css/styles_cierres_mensuales.css">

<div class="cierre-page">

    <section class="cierre-header">

        <div>
            <a
                class="cierre-back"
                href="/cierres_mensuales.php">
                ← Volver
            </a>

            <span class="cierre-eyebrow">
                <?= $cierre['estado'] === 'cerrado'
                    ? 'Cierre finalizado'
                    : 'Borrador' ?>
            </span>

            <h1>
                Cierre <?= e($cierre['periodo']) ?>
            </h1>
        </div>

        <span class="cierre-status <?= $cierre['estado'] === 'cerrado'
            ? 'cierre-status--cerrado'
            : 'cierre-status--borrador' ?>">

            <?= e(ucfirst($cierre['estado'])) ?>

        </span>

    </section>

    <?php if (!empty($error)): ?>

        <div class="cierre-alert cierre-alert--error">
            <?= e($error) ?>
        </div>

    <?php endif; ?>

    <?php if (getString('borrador')): ?>

        <div class="cierre-alert cierre-alert--success">
            El borrador fue generado correctamente.
        </div>

    <?php endif; ?>

    <?php if (getString('cerrado')): ?>

        <div class="cierre-alert cierre-alert--success">
            El período fue cerrado correctamente.
        </div>

    <?php endif; ?>

    <?php
    $resultado = (int) $cierre['resultado'];
    ?>

    <section class="cierre-financial-grid">

        <article class="cierre-kpi cierre-kpi--ingreso">
            <span>Ingresos</span>

            <strong>
                $<?= number_format(
                    (int) $cierre['ingresos'],
                    0,
                    ',',
                    '.'
                ) ?>
            </strong>
        </article>

        <article class="cierre-kpi cierre-kpi--gasto">
            <span>Gastos</span>

            <strong>
                $<?= number_format(
                    (int) $cierre['gastos'],
                    0,
                    ',',
                    '.'
                ) ?>
            </strong>
        </article>

        <article class="cierre-kpi <?= $resultado >= 0
            ? 'cierre-kpi--resultado-positivo'
            : 'cierre-kpi--resultado-negativo' ?>">

            <span>Resultado</span>

            <strong>
                <?= $resultado >= 0 ? '+' : '-' ?>

                $<?= number_format(
                    abs($resultado),
                    0,
                    ',',
                    '.'
                ) ?>
            </strong>
        </article>

    </section>

    <?php if ($cierre['estado'] === 'borrador'): ?>

        <section class="cierre-decision-card">

            <header>
                <h2>✅ Finalizar cierre</h2>

                <p>
                    Selecciona qué hacer con el resultado del período.
                </p>
            </header>

            <form
                method="POST"
                action="/cierres_mensuales.php">

                <input
                    type="hidden"
                    name="cerrar_mes"
                    value="1">

                <input
                    type="hidden"
                    name="cierre_id"
                    value="<?= (int) $cierre['id'] ?>">

                <?php if ($resultado > 0): ?>

                    <label for="accion_resultado">
                        Destino del excedente
                    </label>

                    <select
                        id="accion_resultado"
                        name="accion_resultado"
                        required>

                        <option value="mantener_caja">
                            Mantener en Caja operativa
                        </option>

                        <option value="enviar_contingencia">
                            Transferir a Fondo de contingencia
                        </option>

                        <option value="enviar_inversion">
                            Transferir a Fondo de inversión
                        </option>

                    </select>

                    <label for="monto_transferir">
                        Monto a transferir
                    </label>

                    <input
                        id="monto_transferir"
                        type="number"
                        name="monto_transferir"
                        min="0"
                        max="<?= $resultado ?>"
                        value="<?= $resultado ?>">

                    <p class="cierre-help">
                        Si mantienes el excedente en Caja, el monto será ignorado.
                        También puedes transferir solo una parte.
                    </p>

                <?php elseif ($resultado < 0): ?>

                    <label for="accion_resultado">
                        Tratamiento del déficit
                    </label>

                    <select
                        id="accion_resultado"
                        name="accion_resultado"
                        required>

                        <option value="ninguna">
                            Cerrar sin cubrir el déficit
                        </option>

                        <option value="cubrir_desde_contingencia">
                            Cubrir desde Fondo de contingencia
                        </option>

                    </select>

                    <label for="monto_transferir">
                        Monto de cobertura
                    </label>

                    <input
                        id="monto_transferir"
                        type="number"
                        name="monto_transferir"
                        min="0"
                        max="<?= abs($resultado) ?>"
                        value="<?= abs($resultado) ?>">

                <?php else: ?>

                    <input
                        type="hidden"
                        name="accion_resultado"
                        value="ninguna">

                    <input
                        type="hidden"
                        name="monto_transferir"
                        value="0">

                    <div class="cierre-balanced">
                        El período está equilibrado. No se requiere transferencia.
                    </div>

                <?php endif; ?>

                <label for="observacion">
                    Observación final
                </label>

                <textarea
                    id="observacion"
                    name="observacion"
                    rows="3"><?= e($cierre['observacion'] ?? '') ?></textarea>

                <div class="cierre-actions">

                    <button
                        class="btn"
                        type="submit"
                        onclick="return confirm('¿Confirmas el cierre definitivo de este período?');">

                        Finalizar cierre
                    </button>

                    <a
                        class="btn-danger"
                        href="/cierres_mensuales.php?eliminar_borrador=<?= (int) $cierre['id'] ?>"
                        onclick="return confirm('¿Eliminar este borrador?');">

                        Eliminar borrador
                    </a>

                </div>

            </form>

        </section>

    <?php else: ?>

        <section class="cierre-closed-summary">

            <h2>📌 Decisión aplicada</h2>

            <dl>
                <div>
                    <dt>Acción</dt>

                    <dd>
                        <?= e(ucwords(str_replace(
                            '_',
                            ' ',
                            $cierre['accion_resultado']
                        ))) ?>
                    </dd>
                </div>

                <div>
                    <dt>Monto transferido</dt>

                    <dd>
                        $<?= number_format(
                            (int) $cierre['monto_transferido'],
                            0,
                            ',',
                            '.'
                        ) ?>
                    </dd>
                </div>

                <div>
                    <dt>Código de transferencia</dt>

                    <dd>
                        <?= e(
                            $cierre['transferencia_codigo']
                            ?? 'Sin transferencia'
                        ) ?>
                    </dd>
                </div>

                <div>
                    <dt>Cerrado por</dt>

                    <dd>
                        <?= e(
                            $cierre['cerrador_nombre']
                            ?? 'Sistema'
                        ) ?>
                    </dd>
                </div>

                <div>
                    <dt>Fecha de cierre</dt>

                    <dd>
                        <?= !empty($cierre['cerrado_en'])
                            ? e(date(
                                'd-m-Y H:i',
                                strtotime($cierre['cerrado_en'])
                            ))
                            : '—' ?>
                    </dd>
                </div>
            </dl>

        </section>

    <?php endif; ?>

    <section class="cierre-section">

        <header class="cierre-section__header">
            <h2>🧾 Detalle congelado</h2>
        </header>

        <div class="cierre-table-wrapper">

            <table class="cierre-table">

                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Tipo</th>
                        <th>Descripción</th>
                        <th>Origen</th>
                        <th>Monto</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($detalle as $item): ?>

                        <tr>
                            <td>
                                <?= e(date(
                                    'd-m-Y',
                                    strtotime($item['fecha'])
                                )) ?>
                            </td>

                            <td>
                                <span class="cierre-detail-chip <?= $item['tipo'] === 'ingreso'
                                    ? 'cierre-detail-chip--ingreso'
                                    : 'cierre-detail-chip--gasto' ?>">

                                    <?= e(ucfirst($item['tipo'])) ?>
                                </span>
                            </td>

                            <td>
                                <?= e($item['descripcion']) ?>
                            </td>

                            <td>
                                <?= e(ucfirst($item['modulo_origen'])) ?>
                                #<?= (int) $item['registro_id'] ?>
                            </td>

                            <td>
                                <strong class="<?= $item['tipo'] === 'ingreso'
                                    ? 'resultado-positivo'
                                    : 'resultado-negativo' ?>">

                                    <?= $item['tipo'] === 'ingreso'
                                        ? '+'
                                        : '-' ?>

                                    $<?= number_format(
                                        (int) $item['monto'],
                                        0,
                                        ',',
                                        '.'
                                    ) ?>
                                </strong>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </section>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>
