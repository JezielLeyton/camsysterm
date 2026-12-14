<?php require_once __DIR__ . '/../layouts/dashboard_header.php'; ?>

<div class="panel">

    <h1>🔴 Morosos</h1>

    <table border="1" cellpadding="10">

        <tr>
            <th>Alumno</th>
            <th>Teléfono</th>
            <th>Email</th>
            <th>Cuentas pendientes</th>
            <th>Deuda total</th>
            <th>Acciones</th>
        </tr>

        <?php while ($m = $morosos->fetch(PDO::FETCH_ASSOC)): ?>

            <?php

            $telefono = $m['telefono_apoderado'] ?: $m['telefono_alumno'];

            $telefono = preg_replace('/[^0-9]/', '', $telefono);

            if ($telefono !== '' && substr($telefono, 0, 2) !== '56') {
                $telefono = '56' . $telefono;
            }

            $mensaje = "Hola, buenos días.\n\n";
            $mensaje .= "Le escribimos desde Escuela CAM respecto al alumno/a {$m['alumno']}.\n\n";
            $mensaje .= "Actualmente registra un saldo pendiente de $" . number_format((int)$m['deuda_total'], 0, ',', '.') . ".\n\n";
            $mensaje .= "Si ya realizó el pago, por favor omita este mensaje.\n\n";
            $mensaje .= "Ante cualquier duda puede responder este WhatsApp o comunicarse con nosotros.\n\n";
            $mensaje .= "Muchas gracias.\n\n";
            $mensaje .= "Centro de Aprendizaje Musical";

            $linkWhatsapp = "https://wa.me/{$telefono}?text=" . urlencode($mensaje);

            ?>

            <tr>

                <td><?= e($m['alumno']) ?></td>

                <td>
                    <?= e(!empty($m['telefono_apoderado'])
                        ? $m['telefono_apoderado']
                        : $m['telefono_alumno']) ?>
                </td>

                <td><?= e($m['email']) ?></td>

                <td><?= (int) $m['cuentas_pendientes'] ?></td>

                <td>
                    $<?= number_format((int) $m['deuda_total'], 0, ',', '.') ?>
                </td>

                <td>

                    <a class="btn-secondary"
                        href="morosos.php?detalle=<?= (int) $m['alumno_id'] ?>">
                        Ver deuda
                    </a>

                    <a class="btn-secondary"
                        href="alumnos.php?ver=<?= (int) $m['alumno_id'] ?>">
                        Ficha
                    </a>

                    <?php if ($telefono !== ''): ?>

                        <a class="btn-success"
                            href="<?= e($linkWhatsapp) ?>"
                            target="_blank"
                            rel="noopener noreferrer">
                            📲 WhatsApp
                        </a>

                    <?php endif; ?>

                </td>

            </tr>

        <?php endwhile; ?>

    </table>

</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>