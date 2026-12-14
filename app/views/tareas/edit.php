<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<link rel="stylesheet" href="/css/styles_tareas.css">

<div class="tareas-form-page">

    <section class="tareas-form-header">

        <div>
            <h1>✏️ Editar tarea</h1>

            <p>
                Modifica la información, responsable y fecha límite.
            </p>
        </div>

        <a
            class="btn-secondary"
            href="tareas.php?ver=<?= (int) $tarea['id'] ?>">
            ⬅ Volver
        </a>

    </section>

    <form
        class="tarea-form-card"
        method="POST"
        action="tareas.php">

        <input type="hidden" name="actualizar" value="1">
        <input type="hidden" name="id" value="<?= (int) $tarea['id'] ?>">

        <div class="tarea-form-grid">

            <div class="tarea-form-main">

                <label for="titulo">Título</label>

                <input
                    type="text"
                    id="titulo"
                    name="titulo"
                    maxlength="150"
                    value="<?= e($tarea['titulo']) ?>"
                    required
                    autofocus>

                <label for="descripcion">Descripción</label>

                <textarea
                    id="descripcion"
                    name="descripcion"
                    rows="8"><?= e($tarea['descripcion'] ?? '') ?></textarea>

                <div class="tarea-form-row">

                    <div>
                        <label for="tipo">Tipo</label>

                        <select id="tipo" name="tipo">

                            <option
                                value="tarea"
                                <?= $tarea['tipo'] === 'tarea'
                                    ? 'selected'
                                    : '' ?>>
                                Tarea asignada
                            </option>

                            <option
                                value="recordatorio"
                                <?= $tarea['tipo'] === 'recordatorio'
                                    ? 'selected'
                                    : '' ?>>
                                Recordatorio personal
                            </option>

                        </select>
                    </div>

                    <div>
                        <label for="prioridad">Prioridad</label>

                        <select id="prioridad" name="prioridad">

                            <option
                                value="baja"
                                <?= $tarea['prioridad'] === 'baja'
                                    ? 'selected'
                                    : '' ?>>
                                Baja
                            </option>

                            <option
                                value="media"
                                <?= $tarea['prioridad'] === 'media'
                                    ? 'selected'
                                    : '' ?>>
                                Media
                            </option>

                            <option
                                value="alta"
                                <?= $tarea['prioridad'] === 'alta'
                                    ? 'selected'
                                    : '' ?>>
                                Alta
                            </option>

                        </select>
                    </div>

                </div>

                <label for="responsable_id">Responsable</label>

                <select id="responsable_id" name="responsable_id">

                    <option value="">Sin asignar</option>

                    <?php foreach ($usuarios as $usuario): ?>

                        <option
                            value="<?= (int) $usuario['id'] ?>"
                            <?= (int) ($tarea['responsable_id'] ?? 0)
                                === (int) $usuario['id']
                                ? 'selected'
                                : '' ?>>

                            <?= e($usuario['nombre']) ?>
                            — <?= e(ucfirst($usuario['rol'])) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

                <p class="tarea-form-help" id="ayudaResponsable">
                    Puedes asignar la tarea a cualquier usuario activo.
                </p>

                <label for="fecha_limite">Fecha límite</label>

                <input
                    type="datetime-local"
                    id="fecha_limite"
                    name="fecha_limite"
                    value="<?= !empty($tarea['fecha_limite'])
                                ? e(date(
                                    'Y-m-d\TH:i',
                                    strtotime($tarea['fecha_limite'])
                                ))
                                : '' ?>">

            </div>

            <aside class="tarea-form-aside">

                <h2>🔗 Vincular a un módulo</h2>

                <p>
                    Puedes relacionar la tarea con un registro existente.
                </p>

                <label for="modulo">Módulo</label>

                <select id="modulo" name="modulo">

                    <option value="">Sin vincular</option>

                    <option
                        value="alumnos"
                        <?= $tarea['modulo'] === 'alumnos'
                            ? 'selected'
                            : '' ?>>
                        Alumno
                    </option>

                    <option
                        value="clases"
                        <?= $tarea['modulo'] === 'clases'
                            ? 'selected'
                            : '' ?>>
                        Clase
                    </option>

                    <option
                        value="cuentas"
                        <?= $tarea['modulo'] === 'cuentas'
                            ? 'selected'
                            : '' ?>>
                        Cuenta o pago
                    </option>

                    <option
                        value="eventos"
                        <?= $tarea['modulo'] === 'eventos'
                            ? 'selected'
                            : '' ?>>
                        Evento público
                    </option>

                    <option
                        value="cursos"
                        <?= $tarea['modulo'] === 'cursos'
                            ? 'selected'
                            : '' ?>>
                        Curso público
                    </option>

                    <option
                        value="personal"
                        <?= $tarea['modulo'] === 'personal'
                            ? 'selected'
                            : '' ?>>
                        Personal
                    </option>

                </select>

                <label for="registro_id">ID del registro</label>

                <input
                    type="number"
                    id="registro_id"
                    name="registro_id"
                    min="1"
                    value="<?= !empty($tarea['registro_id'])
                                ? (int) $tarea['registro_id']
                                : '' ?>"
                    placeholder="Ej: 18">

                <div class="tarea-form-info">

                    <strong>Estado actual</strong>

                    <p>
                        <?= e(match ($tarea['estado']) {
                            'pendiente' => 'Pendiente',
                            'en_proceso' => 'En proceso',
                            'finalizada' => 'Finalizada',
                            default => ucfirst($tarea['estado'])
                        }) ?>
                    </p>

                    <p>
                        El estado se cambia desde la ficha de la tarea
                        o desde el tablero.
                    </p>

                </div>

            </aside>

        </div>

        <div class="tarea-form-actions">

            <button class="btn" type="submit">
                Guardar cambios
            </button>

            <a
                class="btn-secondary"
                href="tareas.php?ver=<?= (int) $tarea['id'] ?>">
                Cancelar
            </a>

        </div>

    </form>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tipo = document.getElementById('tipo');
        const responsable = document.getElementById('responsable_id');
        const ayuda = document.getElementById('ayudaResponsable');

        function actualizarTipo() {
            const esRecordatorio = tipo.value === 'recordatorio';

            responsable.disabled = esRecordatorio;

            if (esRecordatorio) {
                ayuda.textContent =
                    'El recordatorio quedará asignado automáticamente a quien lo creó.';
            } else {
                ayuda.textContent =
                    'Puedes asignar la tarea a cualquier usuario activo.';
            }
        }

        tipo.addEventListener('change', actualizarTipo);

        actualizarTipo();
    });
</script>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>