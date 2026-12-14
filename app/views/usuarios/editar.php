<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">

    <div class="panel-header">
        <div>
            <h1>✏️ Editar usuario</h1>
            <p>Modifica los datos, el rol y el estado de la cuenta.</p>
        </div>

        <a class="btn-secondary" href="usuarios.php">
            ⬅ Volver
        </a>
    </div>

    <div class="usuarios-editor-grid">

        <!-- DATOS GENERALES -->
        <section class="usuario-editor-card">

            <h2>👤 Datos del usuario</h2>

            <form method="POST" action="usuarios.php">

                <input type="hidden" name="actualizar" value="1">
                <input type="hidden" name="id" value="<?= (int) $usuario['id'] ?>">

                <label for="nombre">Nombre</label>
                <input
                    type="text"
                    id="nombre"
                    name="nombre"
                    value="<?= e($usuario['nombre']) ?>"
                    required>

                <label for="usuario">Nombre de usuario</label>
                <input
                    type="text"
                    id="usuario"
                    name="usuario"
                    value="<?= e($usuario['usuario']) ?>"
                    required>

                <label for="email">Correo electrónico</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= e($usuario['email'] ?? '') ?>">

                <label for="rol">Rol</label>
                <select id="rol" name="rol" required>

                    <option
                        value="administrador"
                        <?= $usuario['rol'] === 'administrador' ? 'selected' : '' ?>>
                        Administrador
                    </option>

                    <option
                        value="secretaria"
                        <?= $usuario['rol'] === 'secretaria' ? 'selected' : '' ?>>
                        Secretaria
                    </option>
                    <option
                        value="contador"
                        <?= $usuario['rol'] === 'contador' ? 'selected' : '' ?>>
                        Contador
                    </option>

                    <option
                        value="marketing"
                        <?= $usuario['rol'] === 'marketing' ? 'selected' : '' ?>>
                        Marketing
                    </option>

                </select>

                <label for="activo">Estado</label>
                <select id="activo" name="activo">

                    <option
                        value="1"
                        <?= (int) $usuario['activo'] === 1 ? 'selected' : '' ?>>
                        Activo
                    </option>

                    <option
                        value="0"
                        <?= (int) $usuario['activo'] === 0 ? 'selected' : '' ?>>
                        Inactivo
                    </option>

                </select>

                <div class="usuario-meta">

                    <p>
                        <strong>Creado:</strong>
                        <?= !empty($usuario['creado_en'])
                            ? e($usuario['creado_en'])
                            : 'Sin información' ?>
                    </p>

                    <p>
                        <strong>Último acceso:</strong>
                        <?= !empty($usuario['ultimo_login'])
                            ? e($usuario['ultimo_login'])
                            : 'Todavía no ha iniciado sesión' ?>
                    </p>

                </div>

                <button class="btn" type="submit">
                    Guardar cambios
                </button>

            </form>

        </section>

        <!-- CONTRASEÑA -->
        <section class="usuario-editor-card">

            <h2>🔒 Cambiar contraseña</h2>

            <p class="usuario-card-help">
                La contraseña actual no se muestra por seguridad.
            </p>

            <form
                method="POST"
                action="usuarios.php"
                id="formCambiarPassword">

                <input type="hidden" name="cambiar_password" value="1">
                <input type="hidden" name="id" value="<?= (int) $usuario['id'] ?>">

                <label for="password">Nueva contraseña</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    minlength="8"
                    autocomplete="new-password"
                    required>

                <label for="password_confirmacion">Confirmar contraseña</label>
                <input
                    type="password"
                    id="password_confirmacion"
                    minlength="8"
                    autocomplete="new-password"
                    required>

                <p class="password-requisitos">
                    Utiliza al menos 8 caracteres.
                </p>

                <button class="btn" type="submit">
                    Cambiar contraseña
                </button>

            </form>

        </section>

    </div>

</div>

<script>
    const formPassword = document.getElementById('formCambiarPassword');

    formPassword.addEventListener('submit', function(event) {
        const password = document.getElementById('password').value;
        const confirmacion = document.getElementById('password_confirmacion').value;

        if (password !== confirmacion) {
            event.preventDefault();
            alert('Las contraseñas no coinciden.');
            return;
        }

        if (password.length < 8) {
            event.preventDefault();
            alert('La contraseña debe tener al menos 8 caracteres.');
        }
    });
</script>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>