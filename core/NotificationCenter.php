<?php

require_once __DIR__ . '/../app/controllers/NotificacionController.php';

class NotificationCenter
{
    private NotificacionController $controller;

    private int $usuarioId;

    public function __construct(PDO $db)
    {
        $this->controller = new NotificacionController($db);

        $this->usuarioId = (int) ($_SESSION['usuario_id'] ?? 0);
    }

    public function contador(): int
    {
        return $this->controller
            ->contarNoLeidas(
                $this->usuarioId
            );
    }

    public function ultimas(
        int $cantidad = 8
    ): array {

        return $this->controller
            ->listarNoLeidas(
                $this->usuarioId,
                $cantidad
            );
    }

    public function todas(
        int $cantidad = 20
    ): array {

        return $this->controller
            ->listarUsuario(
                $this->usuarioId,
                $cantidad
            );
    }
}
