document.addEventListener("DOMContentLoaded", () => {

    if (!window.flashMessage) {
        return;
    }

    Swal.fire({

        toast: true,

        position: "top-end",

        icon: window.flashMessage.tipo,

        title: window.flashMessage.mensaje,

        showConfirmButton: false,

        timer: 3000,

        timerProgressBar: true

    });

});