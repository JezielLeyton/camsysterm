<?php

class ActivityLogger
{
    private PDO $db;

    private array $iconos = [
        'alumnos' => '👨‍🎓',
        'apoderados' => '👨‍👩‍👧',
        'profesores' => '👨‍🏫',
        'personal' => '👥',
        'clases' => '🎵',
        'cuentas' => '💳',
        'pagos' => '💰',
        'gastos' => '🧾',
        'tareas' => '📝',
        'cursos' => '🎓',
        'eventos' => '🎭',
        'usuarios' => '👤',
        'remuneraciones' => '💼',
        'sistema' => '⚙️',
    ];

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function log(
        ?int $usuarioId,
        string $modulo,
        string $accion,
        string $descripcion,
        ?int $registroId = null,
        ?string $url = null
    ): int {
        $modulo = trim($modulo);
        $accion = trim($accion);
        $descripcion = trim($descripcion);

        if ($modulo === '' || $accion === '' || $descripcion === '') {
            throw new InvalidArgumentException(
                'Módulo, acción y descripción son obligatorios.'
            );
        }

        $sql = "INSERT INTO actividad_sistema
                (
                    usuario_id,
                    modulo,
                    accion,
                    descripcion,
                    registro_id,
                    url
                )
                VALUES
                (
                    :usuario_id,
                    :modulo,
                    :accion,
                    :descripcion,
                    :registro_id,
                    :url
                )";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'usuario_id' => $usuarioId && $usuarioId > 0 ? $usuarioId : null,
            'modulo' => mb_substr($modulo, 0, 50),
            'accion' => mb_substr($accion, 0, 100),
            'descripcion' => mb_substr($descripcion, 0, 255),
            'registro_id' => $registroId && $registroId > 0 ? $registroId : null,
            'url' => $this->urlInterna($url),
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function intentar(
        ?int $usuarioId,
        string $modulo,
        string $accion,
        string $descripcion,
        ?int $registroId = null,
        ?string $url = null
    ): void {
        try {
            $this->log(
                $usuarioId,
                $modulo,
                $accion,
                $descripcion,
                $registroId,
                $url
            );
        } catch (Throwable $e) {
            error_log(
                'Error registrando actividad: ' . $e->getMessage()
            );
        }
    }

    public function ultimas(int $limite = 12): array
    {
        $limite = max(1, min($limite, 100));

        $sql = "SELECT
                    a.*,
                    u.nombre AS usuario_nombre,
                    u.usuario AS nombre_usuario,
                    u.rol AS usuario_rol
                FROM actividad_sistema a
                LEFT JOIN usuarios u
                    ON u.id = a.usuario_id
                ORDER BY a.creado_en DESC, a.id DESC
                LIMIT {$limite}";

        return $this->db
            ->query($sql)
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listar(
        ?string $modulo = null,
        ?int $usuarioId = null,
        ?string $fechaDesde = null,
        ?string $fechaHasta = null,
        int $limite = 300
    ): array {
        $limite = max(1, min($limite, 500));

        $sql = "SELECT
                    a.*,
                    u.nombre AS usuario_nombre,
                    u.usuario AS nombre_usuario,
                    u.rol AS usuario_rol
                FROM actividad_sistema a
                LEFT JOIN usuarios u
                    ON u.id = a.usuario_id
                WHERE 1 = 1";

        $params = [];

        if ($modulo !== null && $modulo !== '') {
            $sql .= " AND a.modulo = :modulo";
            $params['modulo'] = $modulo;
        }

        if ($usuarioId !== null && $usuarioId > 0) {
            $sql .= " AND a.usuario_id = :usuario_id";
            $params['usuario_id'] = $usuarioId;
        }

        if ($fechaDesde !== null && $fechaDesde !== '') {
            $sql .= " AND DATE(a.creado_en) >= :fecha_desde";
            $params['fecha_desde'] = $fechaDesde;
        }

        if ($fechaHasta !== null && $fechaHasta !== '') {
            $sql .= " AND DATE(a.creado_en) <= :fecha_hasta";
            $params['fecha_hasta'] = $fechaHasta;
        }

        $sql .= " ORDER BY a.creado_en DESC, a.id DESC
                  LIMIT {$limite}";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarUsuarios(): array
    {
        return $this->db
            ->query(
                "SELECT id, nombre, usuario, rol
                 FROM usuarios
                 WHERE activo = 1
                 ORDER BY nombre ASC"
            )
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function modulosDisponibles(): array
    {
        $stmt = $this->db->query(
            "SELECT DISTINCT modulo
             FROM actividad_sistema
             ORDER BY modulo ASC"
        );

        return array_column(
            $stmt->fetchAll(PDO::FETCH_ASSOC),
            'modulo'
        );
    }

    public function icono(string $modulo): string
    {
        return $this->iconos[$modulo] ?? '📌';
    }

    public function tiempoTranscurrido(?string $fecha): string
    {
        if (!$fecha) {
            return '';
        }

        $timestamp = strtotime($fecha);

        if ($timestamp === false) {
            return '';
        }

        $diferencia = time() - $timestamp;

        if ($diferencia < 60) {
            return 'Hace unos segundos';
        }

        if ($diferencia < 3600) {
            $minutos = (int) floor($diferencia / 60);

            return 'Hace ' . $minutos
                . ($minutos === 1 ? ' minuto' : ' minutos');
        }

        if ($diferencia < 86400) {
            $horas = (int) floor($diferencia / 3600);

            return 'Hace ' . $horas
                . ($horas === 1 ? ' hora' : ' horas');
        }

        if ($diferencia < 604800) {
            $dias = (int) floor($diferencia / 86400);

            return 'Hace ' . $dias
                . ($dias === 1 ? ' día' : ' días');
        }

        return date('d-m-Y H:i', $timestamp);
    }

    public function etiquetaFecha(string $fecha): string
    {
        $dia = date('Y-m-d', strtotime($fecha));

        if ($dia === date('Y-m-d')) {
            return 'Hoy';
        }

        if ($dia === date('Y-m-d', strtotime('-1 day'))) {
            return 'Ayer';
        }

        return date('d-m-Y', strtotime($fecha));
    }

    private function urlInterna(?string $url): ?string
    {
        $url = trim((string) ($url ?? ''));

        if ($url === '') {
            return null;
        }

        if (
            !str_starts_with($url, '/')
            || str_starts_with($url, '//')
        ) {
            return null;
        }

        return mb_substr($url, 0, 255);
    }
}
