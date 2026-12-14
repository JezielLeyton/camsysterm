<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/permisos.php';
require_once __DIR__ . '/../app/controllers/UsuarioController.php';

requireLogin();

$controller = new UsuarioController($db);

$usuario = $controller->find((int) $_SESSION['usuario_id']);

if (!$usuario) {
    session_destroy();
    redirect('login.php');
}

$error = null;
$mensaje = null;

/* ACTUALIZAR PERFIL */
if (post('actualizar_perfil') !== null) {

    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($nombre === '') {
        $error = 'El nombre es obligatorio.';
    } else {
        $stmt = $db->prepare(
            "UPDATE usuarios
             SET nombre = ?, email = ?
             WHERE id = ?"
        );

        $stmt->execute([
            $nombre,
            $email !== '' ? $email : null,
            (int) $_SESSION['usuario_id']
        ]);

        $_SESSION['usuario_nombre'] = $nombre;

        $mensaje = 'Datos personales actualizados correctamente.';
        $usuario = $controller->find((int) $_SESSION['usuario_id']);
    }
}

/* CAMBIAR CONTRASEÑA */
if (post('cambiar_password') !== null) {

    $passwordActual = $_POST['password_actual'] ?? '';
    $passwordNueva = $_POST['password_nueva'] ?? '';
    $passwordConfirmacion = $_POST['password_confirmacion'] ?? '';

    if (!password_verify($passwordActual, $usuario['password_hash'])) {
        $error = 'La contraseña actual no es correcta.';
    } elseif (strlen($passwordNueva) < 8) {
        $error = 'La nueva contraseña debe tener al menos 8 caracteres.';
    } elseif ($passwordNueva !== $passwordConfirmacion) {
        $error = 'Las contraseñas nuevas no coinciden.';
    } else {
        $controller->cambiarPassword(
            (int) $_SESSION['usuario_id'],
            $passwordNueva
        );

        $mensaje = 'Contraseña actualizada correctamente.';
    }
}

require_once __DIR__ . '/../app/views/layouts/dashboard_header.php';
?>

<div class="panel">

    <div class="panel-header">
        <div>
            <h1>👤 Mi cuenta</h1>
            <p>Administra tus datos personales y tu contraseña.</p>
        </div>
    </div>

    <?php if ($mensaje): ?>
        <div class="alert alert-success">
            <?= e($mensaje) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <div class="usuarios-editor-grid">

        <section class="usuario-editor-card">

            <h2>Datos personales</h2>

            <form method="POST" action="mi_cuenta.php">

                <input type="hidden" name="actualizar_perfil" value="1">

                <label>Nombre</label>
                <input
                    type="text"
                    name="nombre"
                    value="<?= e($usuario['nombre']) ?>"
                    required>

                <label>Usuario</label>
                <input
                    type="text"
                    value="<?= e($usuario['usuario']) ?>"
                    disabled>

                <label>Correo electrónico</label>
                <input
                    type="email"
                    name="email"
                    value="<?= e($usuario['email'] ?? '') ?>">

                <label>Rol</label>
                <input
                    type="text"
                    value="<?= e(ucfirst($usuario['rol'])) ?>"
                    disabled>

                <button class="btn" type="submit">
                    Guardar datos
                </button>

            </form>

        </section>

        <section class="usuario-editor-card">

            <h2>🔒 Cambiar contraseña</h2>

            <form method="POST" action="mi_cuenta.php">

                <input type="hidden" name="cambiar_password" value="1">

                <label>Contraseña actual</label>
                <input
                    type="password"
                    name="password_actual"
                    autocomplete="current-password"
                    required>

                <label>Nueva contraseña</label>
                <input
                    type="password"
                    name="password_nueva"
                    minlength="8"
                    autocomplete="new-password"
                    required>

                <label>Confirmar nueva contraseña</label>
                <input
                    type="password"
                    name="password_confirmacion"
                    minlength="8"
                    autocomplete="new-password"
                    required>

                <button class="btn" type="submit">
                    Cambiar contraseña
                </button>

            </form>

        </section>

    </div>

</div>

<?php require_once __DIR__ . '/../app/views/layouts/dashboard_footer.php'; ?>