<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">

    <div class="panel-header">

        <h1>Usuarios del sistema</h1>

        <a class="btn" href="usuarios.php?crear">
            + Nuevo usuario
        </a>

    </div>

    <table class="tabla">

        <thead>

            <tr>

                <th>Nombre</th>
                <th>Usuario</th>
                <th>Correo</th>
                <th>Rol</th>
                <th>Estado</th>
                <th>Último acceso</th>
                <th></th>

            </tr>

        </thead>

        <tbody>

            <?php while ($u = $usuarios->fetch(PDO::FETCH_ASSOC)): ?>

                <tr>

                    <td><?= e($u['nombre']) ?></td>

                    <td><?= e($u['usuario']) ?></td>

                    <td><?= e($u['email']) ?></td>

                    <td><?= ucfirst($u['rol']) ?></td>

                    <td>

                        <?php if ($u['activo']): ?>

                            <span class="badge badge-success">
                                Activo
                            </span>

                        <?php else: ?>

                            <span class="badge badge-danger">
                                Inactivo
                            </span>

                        <?php endif; ?>

                    </td>

                    <td>

                        <?= $u['ultimo_login'] ? e($u['ultimo_login']) : '-' ?>

                    </td>

                    <td>

                        <a href="usuarios.php?editar=<?= $u['id'] ?>">
                            Editar
                        </a>

                    </td>

                </tr>

            <?php endwhile; ?>

        </tbody>

    </table>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>