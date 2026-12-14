<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">

    <h1>Nuevo usuario</h1>

    <form method="POST">

        <input type="hidden" name="crear" value="1">

        <label>Nombre</label>

        <input
            type="text"
            name="nombre"
            required>

        <label>Usuario</label>

        <input
            type="text"
            name="usuario"
            required>

        <label>Email</label>

        <input
            type="email"
            name="email">

        <label>Contraseña</label>

        <input
            type="password"
            name="password"
            required>

        <label>Rol</label>

        <select name="rol">

            <option value="administrador">Administrador</option>

            <option value="secretaria">Secretaria</option>
            <option value="contador">Contador</option>

            <option value="marketing">Marketing</option>

        </select>

        <label>

            <input
                type="checkbox"
                name="activo"
                checked
                value="1">

            Usuario activo

        </label>

        <br><br>

        <button class="btn">

            Guardar

        </button>

        <a class="btn-secondary"
            href="usuarios.php">

            Cancelar

        </a>

    </form>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>