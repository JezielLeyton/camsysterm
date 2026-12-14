<?php
$logoPath = __DIR__ . '/../../../public/img/logo_cam.jpg';
$logoBase64 = '';

if (file_exists($logoPath)) {
    $logoBase64 = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($logoPath));
}

$tituloDocumento = $tituloDocumento ?? 'Documento CAM';
$codigoDocumento = $codigoDocumento ?? 'DOC-' . date('Y') . '-' . str_pad('1', 5, '0', STR_PAD_LEFT);
?>

<table class="pdf-header-table">
    <tr>

        <td class="pdf-logo-cell">

            <?php if ($logoBase64): ?>

                <img src="<?= e($logoBase64) ?>" class="pdf-logo">

            <?php endif; ?>

        </td>

        <td class="pdf-title-cell">

            <div class="pdf-title">
                <?= e($tituloDocumento) ?>
            </div>

            <div class="pdf-document-code">
                N° <?= e($codigoDocumento) ?>
            </div>

            <div class="pdf-subtitle">
                Centro de Aprendizaje Musical - Escuela CAM<br>
                Arica, Chile | +56 9 7683 3838<br>
                centro.aprendizaje.musical@gmail.com
            </div>

        </td>

    </tr>
</table>