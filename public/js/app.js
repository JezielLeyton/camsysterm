document.addEventListener("DOMContentLoaded", () => {
    inicializarSidebar();
    inicializarNotificaciones();
});

function inicializarSidebar() {
    const botonSidebar = document.getElementById("sidebarToggle");
    const layout = document.querySelector(".dashboard-layout");

    if (!botonSidebar || !layout) {
        return;
    }

    const colapsado =
        localStorage.getItem("sidebarCollapsed") === "1";

    if (colapsado) {
        layout.classList.add("sidebar-collapsed");
        botonSidebar.setAttribute("aria-expanded", "false");
    }

    botonSidebar.addEventListener("click", () => {
        layout.classList.toggle("sidebar-collapsed");

        const estaColapsado =
            layout.classList.contains("sidebar-collapsed");

        botonSidebar.setAttribute(
            "aria-expanded",
            estaColapsado ? "false" : "true"
        );

        localStorage.setItem(
            "sidebarCollapsed",
            estaColapsado ? "1" : "0"
        );
    });
}

function inicializarNotificaciones() {
    const botonNotificaciones =
        document.getElementById("notificationButton");

    const panelNotificaciones =
        document.getElementById("notificationDropdown");

    if (!botonNotificaciones || !panelNotificaciones) {
        return;
    }

    function cerrarNotificaciones() {
        panelNotificaciones.hidden = true;

        botonNotificaciones.setAttribute(
            "aria-expanded",
            "false"
        );
    }

    botonNotificaciones.addEventListener("click", (evento) => {
        evento.stopPropagation();

        const seAbrira = panelNotificaciones.hidden;

        panelNotificaciones.hidden = !seAbrira;

        botonNotificaciones.setAttribute(
            "aria-expanded",
            seAbrira ? "true" : "false"
        );
    });

    panelNotificaciones.addEventListener("click", (evento) => {
        evento.stopPropagation();
    });

    document.addEventListener("click", cerrarNotificaciones);

    document.addEventListener("keydown", (evento) => {
        if (evento.key === "Escape") {
            cerrarNotificaciones();
        }
    });
}