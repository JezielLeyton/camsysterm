<?php

require_once __DIR__ . '/../config/bootstrap.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = null;

if (!empty($_SESSION['usuario_id'])) {
    redirect('dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $db->prepare(
        "SELECT *
         FROM usuarios
         WHERE usuario = ?
         AND activo = 1
         LIMIT 1"
    );

    $stmt->execute([$usuario]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['usuario_id'] = $user['id'];
        $_SESSION['usuario_nombre'] = $user['nombre'];
        $_SESSION['usuario_usuario'] = $user['usuario'];
        $_SESSION['usuario_rol'] = $user['rol'];

        $stmt = $db->prepare(
            "UPDATE usuarios
             SET ultimo_login = NOW()
             WHERE id = ?"
        );
        $stmt->execute([$user['id']]);

        redirect('dashboard.php');
    }

    $error = "Usuario o contraseña incorrectos.";
}

require_once __DIR__ . '/../app/views/layouts/public_header.php';
?>

<main class="contenedor public-main">
    <section class="public-card">
        <div class="public-card__body">
            <h1>Escuela CAM</h1>
            <h2>Iniciar sesión</h2>

            <?php if ($error): ?>
                <p style="color:red;"><?= e($error) ?></p>
            <?php endif; ?>

            <form method="POST">
                <label>Usuario</label><br>
                <input type="text" name="usuario" required autofocus>

                <br><br>

                <label>Contraseña</label><br>
                <input type="password" name="password" required>

                <br><br>

                <button class="public-btn" type="submit">Entrar</button>
            </form>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/../app/views/layouts/public_footer.php'; ?>