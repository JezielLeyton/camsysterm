document.addEventListener("DOMContentLoaded", () => {
    const botonesConfirmacion = document.querySelectorAll("[data-confirm]");

    botonesConfirmacion.forEach((boton) => {
        boton.addEventListener("click", async (evento) => {
            evento.preventDefault();

            const url = boton.getAttribute("href");
            const mensaje = boton.dataset.confirm;

            if (!url) {
                return;
            }

            const resultado = await Swal.fire({
                title: "Confirmar acción",
                text: mensaje,
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, continuar",
                cancelButtonText: "Cancelar",
                reverseButtons: true,
                focusCancel: true
            });

            if (resultado.isConfirmed) {
                window.location.href = url;
            }
        });
    });
});