<?php

class NotificacionController
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function crear(array $data): int
    {
        $sql = "INSERT INTO notificaciones (
                    usuario_id,
                    titulo,
                    mensaje,
                    tipo,
                    modulo,
                    registro_id,
                    url
                ) VALUES (
                    :usuario_id,
                    :titulo,
                    :mensaje,
                    :tipo,
                    :modulo,
                    :registro_id,
                    :url
                )";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'usuario_id' => (int) $data['usuario_id'],
            'titulo' => trim($data['titulo']),
            'mensaje' => !empty($data['mensaje'])
                ? trim($data['mensaje'])
                : null,
            'tipo' => $this->tipoValido(
                $data['tipo'] ?? 'info'
            ),
            'modulo' => !empty($data['modulo'])
                ? trim($data['modulo'])
                : null,
            'registro_id' => !empty($data['registro_id'])
                ? (int) $data['registro_id']
                : null,
            'url' => !empty($data['url'])
                ? trim($data['url'])
                : null,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function listarUsuario(
        int $usuarioId,
        int $limite = 20
    ): array {
        $limite = max(1, min($limite, 100));

        $sql = "SELECT *
                FROM notificaciones
                WHERE usuario_id = ?
                ORDER BY creado_en DESC, id DESC
                LIMIT {$limite}";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$usuarioId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarNoLeidas(
        int $usuarioId,
        int $limite = 10
    ): array {
        $limite = max(1, min($limite, 50));

        $sql = "SELECT *
                FROM notificaciones
                WHERE usuario_id = ?
                AND leida = 0
                ORDER BY creado_en DESC, id DESC
                LIMIT {$limite}";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$usuarioId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function contarNoLeidas(int $usuarioId): int
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*)
             FROM notificaciones
             WHERE usuario_id = ?
             AND leida = 0"
        );

        $stmt->execute([$usuarioId]);

        return (int) $stmt->fetchColumn();
    }

    public function find(int $id): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT *
             FROM notificaciones
             WHERE id = ?
             LIMIT 1"
        );

        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function perteneceUsuario(
        array $notificacion,
        int $usuarioId
    ): bool {
        return (int) $notificacion['usuario_id'] === $usuarioId;
    }

    public function marcarLeida(
        int $id,
        int $usuarioId
    ): bool {
        $stmt = $this->db->prepare(
            "UPDATE notificaciones
             SET leida = 1,
                 leida_en = NOW()
             WHERE id = ?
             AND usuario_id = ?"
        );

        return $stmt->execute([
            $id,
            $usuarioId
        ]);
    }

    public function marcarTodasLeidas(
        int $usuarioId
    ): bool {
        $stmt = $this->db->prepare(
            "UPDATE notificaciones
             SET leida = 1,
                 leida_en = NOW()
             WHERE usuario_id = ?
             AND leida = 0"
        );

        return $stmt->execute([$usuarioId]);
    }

    public function eliminar(
        int $id,
        int $usuarioId
    ): bool {
        $stmt = $this->db->prepare(
            "DELETE FROM notificaciones
             WHERE id = ?
             AND usuario_id = ?"
        );

        return $stmt->execute([
            $id,
            $usuarioId
        ]);
    }

    private function tipoValido(string $tipo): string
    {
        $permitidos = [
            'info',
            'exito',
            'advertencia',
            'error',
            'tarea'
        ];

        return in_array($tipo, $permitidos, true)
            ? $tipo
            : 'info';
    }
}
