<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/permisos.php';
require_once __DIR__ . '/../core/Dashboard.php';
require_once __DIR__ . '/../app/controllers/DashboardController.php';

requireLogin();
requirePermiso('dashboard');

$usuarioId = (int) $_SESSION['usuario_id'];
$rolActual = $_SESSION['usuario_rol'] ?? '';

$dashboardSistema = new Dashboard();
$dashboardController = new DashboardController($db);

$resumen = $dashboardController->resumenGeneral(
    $usuarioId,
    $rolActual
);

$proximasClases = tienePermiso('clases')
    ? $dashboardController->proximasClasesHoy(8)
    : [];

$proximasTareas = tienePermiso('tareas')
    ? $dashboardController->proximasTareas(
        $usuarioId,
        $rolActual,
        6
    )
    : [];

$ultimosPagos = tienePermiso('cuentas')
    ? $dashboardController->ultimosPagos(5)
    : [];

$accionesRapidas = $dashboardSistema->accionesRapidas();

require_once __DIR__
    . '/../app/views/layouts/dashboard_header.php';
?>

<div class="dashboard-content">

    <section class="dashboard-welcome">

        <div>
            <span class="dashboard-welcome__eyebrow">
                CAM System
            </span>

            <h1>
                <?= e($dashboardController->saludo()) ?>,
                <?= e($_SESSION['usuario_nombre']) ?> 👋
            </h1>

            <p>
                Hoy es <?= e($dashboardController->fechaLarga()) ?>.
                Estas son las novedades de la academia.
            </p>
        </div>

        <a
            class="btn-secondary"
            href="/tareas.php?crear=1">
            + Nueva tarea
        </a>

    </section>

    <section class="dashboard-real-stats">

        <?php if (tienePermiso('alumnos')): ?>

            <a
                class="dashboard-metric dashboard-metric--blue"
                href="/alumnos.php">

                <span class="dashboard-metric__icon">👨‍🎓</span>

                <div>
                    <span>Alumnos registrados</span>
                    <strong><?= (int) $resumen['alumnos'] ?></strong>
                    <small>Ver estudiantes</small>
                </div>

            </a>

        <?php endif; ?>

        <?php if (tienePermiso('clases')): ?>

            <a
                class="dashboard-metric dashboard-metric--green"
                href="/clases.php?calendario=1">

                <span class="dashboard-metric__icon">🎵</span>

                <div>
                    <span>Clases de hoy</span>
                    <strong><?= (int) $resumen['clases_hoy'] ?></strong>
                    <small>Ver calendario</small>
                </div>

            </a>

        <?php endif; ?>

        <?php if (tienePermiso('morosos')): ?>

            <a
                class="dashboard-metric dashboard-metric--red"
                href="/morosos.php">

                <span class="dashboard-metric__icon">🚨</span>

                <div>
                    <span>Alumnos morosos</span>
                    <strong><?= (int) $resumen['morosos'] ?></strong>

                    <small>
                        Saldo:
                        $<?= number_format(
                                (int) $resumen['saldo_pendiente'],
                                0,
                                ',',
                                '.'
                            ) ?>
                    </small>
                </div>

            </a>

        <?php endif; ?>

        <?php if (tienePermiso('tareas')): ?>

            <a
                class="dashboard-metric dashboard-metric--purple"
                href="/tareas.php">

                <span class="dashboard-metric__icon">📝</span>

                <div>
                    <span>Tareas pendientes</span>
                    <strong>
                        <?= (int) $resumen['tareas_pendientes'] ?>
                    </strong>

                    <small>
                        <?= (int) $resumen['tareas_vencidas'] ?>
                        vencidas
                    </small>
                </div>

            </a>

        <?php endif; ?>

        <?php if (tienePermiso('cuentas')): ?>

            <a
                class="dashboard-metric dashboard-metric--amber"
                href="/cuentas.php">

                <span class="dashboard-metric__icon">💳</span>

                <div>
                    <span>Pagos recibidos hoy</span>
                    <strong><?= (int) $resumen['pagos_hoy'] ?></strong>

                    <small>
                        $<?= number_format(
                                (int) $resumen['monto_pagado_hoy'],
                                0,
                                ',',
                                '.'
                            ) ?>
                    </small>
                </div>

            </a>

        <?php endif; ?>

    </section>

    <section class="dashboard-information-grid">

        <?php if (tienePermiso('clases')): ?>

            <article class="dashboard-info-panel">

                <header class="dashboard-info-panel__header">

                    <div>
                        <h2>📅 Próximas clases de hoy</h2>
                        <p>Clases pendientes desde la hora actual.</p>
                    </div>

                    <a href="/clases.php?calendario=1">
                        Ver calendario
                    </a>

                </header>

                <?php if (empty($proximasClases)): ?>

                    <div class="dashboard-empty">
                        <span>🎼</span>
                        <p>No quedan clases programadas para hoy.</p>
                    </div>

                <?php else: ?>

                    <div class="dashboard-table-wrapper">

                        <table class="dashboard-data-table">

                            <thead>
                                <tr>
                                    <th>Hora</th>
                                    <th>Especialidad</th>
                                    <th>Profesor</th>
                                    <th>Sala</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php foreach ($proximasClases as $clase): ?>

                                    <tr>
                                        <td>
                                            <strong>
                                                <?= e(
                                                    substr(
                                                        $clase['hora_inicio'],
                                                        0,
                                                        5
                                                    )
                                                ) ?>
                                            </strong>
                                        </td>

                                        <td>
                                            <?= e(
                                                $clase['especialidad']
                                                    ?? 'Sin especialidad'
                                            ) ?>

                                            <small>
                                                <?= e(
                                                    ucfirst($clase['tipo'])
                                                ) ?>
                                            </small>
                                        </td>

                                        <td>
                                            <?= e($clase['profesor']) ?>
                                        </td>

                                        <td>
                                            <?= e($clase['sala']) ?>
                                        </td>
                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                <?php endif; ?>

            </article>

        <?php endif; ?>

        <?php if (tienePermiso('tareas')): ?>

            <article class="dashboard-info-panel">

                <header class="dashboard-info-panel__header">

                    <div>
                        <h2>📝 Tareas prioritarias</h2>

                        <p>
                            <?= (int) $resumen['tareas_en_proceso'] ?>
                            en proceso.
                        </p>
                    </div>

                    <a href="/tareas.php">
                        Ver tareas
                    </a>

                </header>

                <?php if (empty($proximasTareas)): ?>

                    <div class="dashboard-empty">
                        <span>✅</span>
                        <p>No tienes tareas pendientes.</p>
                    </div>

                <?php else: ?>

                    <div class="dashboard-task-list">

                        <?php foreach ($proximasTareas as $tarea): ?>

                            <?php
                            $vencida = !empty($tarea['fecha_limite'])
                                && strtotime($tarea['fecha_limite']) < time();

                            $prioridad = $tarea['prioridad'] ?? 'media';
                            ?>

                            <a
                                class="dashboard-task
                                dashboard-task--<?= e($prioridad) ?>
                                <?= $vencida
                                    ? 'dashboard-task--vencida'
                                    : '' ?>"
                                href="/tareas.php?ver=<?= (int) $tarea['id'] ?>">

                                <div>
                                    <strong>
                                        <?= e($tarea['titulo']) ?>
                                    </strong>

                                    <span>
                                        <?= e(
                                            $tarea['responsable_nombre']
                                                ?? 'Sin responsable'
                                        ) ?>
                                    </span>
                                </div>

                                <div class="dashboard-task__meta">

                                    <?php if ($vencida): ?>
                                        <span class="dashboard-task__late">
                                            Vencida
                                        </span>
                                    <?php endif; ?>

                                    <?php if (!empty($tarea['fecha_limite'])): ?>
                                        <small>
                                            <?= e(
                                                date(
                                                    'd-m H:i',
                                                    strtotime(
                                                        $tarea['fecha_limite']
                                                    )
                                                )
                                            ) ?>
                                        </small>
                                    <?php endif; ?>

                                </div>

                            </a>

                        <?php endforeach; ?>

                    </div>

                <?php endif; ?>

            </article>

        <?php endif; ?>

        <?php if (tienePermiso('cuentas')): ?>

            <article class="dashboard-info-panel">

                <header class="dashboard-info-panel__header">

                    <div>
                        <h2>💰 Últimos pagos</h2>
                        <p>Movimientos recibidos recientemente.</p>
                    </div>

                    <a href="/cuentas.php">
                        Ver cuentas
                    </a>

                </header>

                <?php if (empty($ultimosPagos)): ?>

                    <div class="dashboard-empty">
                        <span>💳</span>
                        <p>No existen pagos registrados.</p>
                    </div>

                <?php else: ?>

                    <div class="dashboard-payment-list">

                        <?php foreach ($ultimosPagos as $pago): ?>

                            <div class="dashboard-payment">

                                <div class="dashboard-payment__icon">
                                    💵
                                </div>

                                <div>
                                    <strong>
                                        <?= e($pago['alumno']) ?>
                                    </strong>

                                    <span>
                                        <?= e(ucfirst($pago['concepto'])) ?>
                                        · <?= e($pago['periodo']) ?>
                                    </span>
                                </div>

                                <div class="dashboard-payment__amount">

                                    <strong>
                                        $<?= number_format(
                                                (int) $pago['monto'],
                                                0,
                                                ',',
                                                '.'
                                            ) ?>
                                    </strong>

                                    <small>
                                        <?= e(
                                            date(
                                                'd-m H:i',
                                                strtotime($pago['fecha'])
                                            )
                                        ) ?>
                                    </small>

                                </div>

                            </div>

                        <?php endforeach; ?>

                    </div>

                <?php endif; ?>

            </article>

        <?php endif; ?>

    </section>

    <?php if (!empty($accionesRapidas)): ?>

        <section class="dashboard-quick-actions">

            <div class="dashboard-section-header">

                <div>
                    <h2>⚡ Acciones rápidas</h2>
                    <p>Accesos disponibles según tu rol.</p>
                </div>

            </div>

            <div class="quick-actions-grid">

                <?php foreach ($accionesRapidas as $clave => $modulo): ?>

                    <?php
                    $urlAccion = match ($clave) {
                        'alumnos' => '/alumnos.php?crear=1',
                        'personal' => '/personal.php?crear=1',
                        'clases' => '/clases.php?crear=1',
                        'profesores' => '/profesores.php?crear=1',
                        'matriculas' => '/matriculas.php',
                        'cuentas' => '/cuentas.php',
                        'gastos' => '/gastos.php?crear=1',
                        'eventos' => '/eventos_publicos_admin.php?crear=1',
                        'cursos' => '/cursos_publicos_admin.php?crear=1',
                        'tareas' => '/tareas.php?crear=1',
                        default => $modulo['url'],
                    };
                    ?>

                    <a
                        class="quick-action-card"
                        href="<?= e($urlAccion) ?>">

                        <span class="quick-action-icon">
                            <?= e($modulo['icono'] ?? '➕') ?>
                        </span>

                        <span>
                            <?= e($modulo['nombre']) ?>
                        </span>

                    </a>

                <?php endforeach; ?>

            </div>

        </section>

    <?php endif; ?>

</div>

<?php require_once __DIR__
    . '/../app/views/layouts/dashboard_footer.php'; ?>