<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<link rel="stylesheet" href="/css/styles_tareas.css">

<div class="tareas-form-page">

    <section class="tareas-form-header">
        <div>
            <h1>➕ Nueva tarea</h1>
            <p>Crea una tarea para el equipo o un recordatorio personal.</p>
        </div>

        <a class="btn-secondary" href="tareas.php">
            ⬅ Volver
        </a>
    </section>

    <form
        class="tarea-form-card"
        method="POST"
        action="tareas.php">

        <input type="hidden" name="crear" value="1">

        <div class="tarea-form-grid">

            <div class="tarea-form-main">

                <label for="titulo">Título</label>
                <input
                    type="text"
                    id="titulo"
                    name="titulo"
                    maxlength="150"
                    placeholder="Ej: Llamar al apoderado de Martín"
                    required
                    autofocus>

                <label for="descripcion">Descripción</label>
                <textarea
                    id="descripcion"
                    name="descripcion"
                    rows="8"
                    placeholder="Describe lo que se debe realizar..."></textarea>

                <div class="tarea-form-row">

                    <div>
                        <label for="tipo">Tipo</label>

                        <select id="tipo" name="tipo">
                            <option value="tarea">Tarea asignada</option>
                            <option value="recordatorio">Recordatorio personal</option>
                        </select>
                    </div>

                    <div>
                        <label for="prioridad">Prioridad</label>

                        <select id="prioridad" name="prioridad">
                            <option value="baja">Baja</option>
                            <option value="media" selected>Media</option>
                            <option value="alta">Alta</option>
                        </select>
                    </div>

                </div>

                <label for="responsable_id">Responsable</label>

                <select id="responsable_id" name="responsable_id">
                    <option value="">Sin asignar</option>

                    <?php foreach ($usuarios as $usuario): ?>
                        <option value="<?= (int) $usuario['id'] ?>">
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
                    name="fecha_limite">

            </div>

            <aside class="tarea-form-aside">

                <h2>🔗 Vincular a un módulo</h2>

                <p>
                    Esta sección es opcional. Permite abrir directamente
                    el registro relacionado desde la tarea.
                </p>

                <label for="modulo">Módulo</label>

                <select id="modulo" name="modulo">
                    <option value="">Sin vincular</option>
                    <option value="alumnos">Alumno</option>
                    <option value="clases">Clase</option>
                    <option value="cuentas">Cuenta o pago</option>
                    <option value="eventos">Evento público</option>
                    <option value="cursos">Curso público</option>
                    <option value="personal">Personal</option>
                </select>

                <label for="registro_id">ID del registro</label>

                <input
                    type="number"
                    id="registro_id"
                    name="registro_id"
                    min="1"
                    placeholder="Ej: 18">

                <div class="tarea-form-info">
                    <strong>Ejemplo</strong>

                    <p>
                        Para enlazar una tarea con el alumno ID 18:
                    </p>

                    <p>
                        Módulo: <strong>Alumno</strong><br>
                        ID: <strong>18</strong>
                    </p>
                </div>

            </aside>

        </div>

        <div class="tarea-form-actions">

            <button class="btn" type="submit">
                Guardar tarea
            </button>

            <a class="btn-secondary" href="tareas.php">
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
                responsable.value = '';

                ayuda.textContent =
                    'El recordatorio se asignará automáticamente a tu cuenta.';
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