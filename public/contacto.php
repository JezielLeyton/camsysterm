<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../app/views/layouts/public_header.php';
?>

<main class="contenedor public-page">

    <section class="public-card public-contacto">

        <div class="public-card__body">

            <h2>📩 Contacto</h2>

            <p>
                Escríbenos tu consulta y te responderemos por WhatsApp.
            </p>

            <form id="formContacto">

                <label>Nombre</label>
                <input type="text" id="nombre" required>

                <label>Teléfono</label>
                <input type="tel" id="telefono" required>

                <label>Consulta</label>
                <textarea id="consulta" rows="5" required></textarea>

                <br><br>

                <button class="public-btn" type="submit">
                    Enviar por WhatsApp
                </button>

            </form>

        </div>

    </section>

</main>

<script>
    document.getElementById('formContacto').addEventListener('submit', function(e) {
        e.preventDefault();

        const nombre = document.getElementById('nombre').value.trim();
        const telefono = document.getElementById('telefono').value.trim();
        const consulta = document.getElementById('consulta').value.trim();

        const numeroCAM = '56976833838'; // Cambia este número por el WhatsApp real de CAM

        const mensaje =
            `Hola Escuela CAM, tengo una consulta:%0A%0A` +
            `Nombre: ${encodeURIComponent(nombre)}%0A` +
            `Teléfono: ${encodeURIComponent(telefono)}%0A` +
            `Consulta: ${encodeURIComponent(consulta)}`;

        window.open(`https://wa.me/${numeroCAM}?text=${mensaje}`, '_blank');
    });
</script>

<?php require_once __DIR__ . '/../app/views/layouts/public_footer.php'; ?>