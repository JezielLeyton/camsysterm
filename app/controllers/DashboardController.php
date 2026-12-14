<?php

class DashboardController
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /* =========================================
       RESUMEN GENERAL
    ========================================= */

    public function resumenGeneral(
        int $usuarioId,
        string $rol
    ): array {
        return [
            'alumnos' => $this->contarAlumnos(),
            'clases_hoy' => $this->contarClasesHoy(),
            'morosos' => $this->contarMorosos(),
            'saldo_pendiente' => $this->saldoPendiente(),
            'pagos_hoy' => $this->contarPagosHoy(),
            'monto_pagado_hoy' => $this->montoPagadoHoy(),
            'tareas_pendientes' => $this->contarTareas(
                $usuarioId,
                $rol,
                'pendiente'
            ),
            'tareas_en_proceso' => $this->contarTareas(
                $usuarioId,
                $rol,
                'en_proceso'
            ),
            'tareas_vencidas' => $this->contarTareasVencidas(
                $usuarioId,
                $rol
            ),
        ];
    }

    /* =========================================
       ALUMNOS
    ========================================= */

    private function contarAlumnos(): int
    {
        return (int) $this->db
            ->query("SELECT COUNT(*) FROM alumnos")
            ->fetchColumn();
    }

    /* =========================================
       CLASES DE HOY
    ========================================= */

    private function contarClasesHoy(): int
    {
        $dia = $this->diaSemanaActual();

        if ($dia === null) {
            return 0;
        }

        $stmt = $this->db->prepare(
            "SELECT COUNT(*)
             FROM clases
             WHERE dia_semana = ?"
        );

        $stmt->execute([$dia]);

        return (int) $stmt->fetchColumn();
    }

    public function proximasClasesHoy(
        int $limite = 8
    ): array {
        $dia = $this->diaSemanaActual();

        if ($dia === null) {
            return [];
        }

        $limite = max(1, min($limite, 20));

        $sql = "SELECT
                    c.id,
                    c.tipo,
                    c.dia_semana,
                    c.hora_inicio,
                    c.hora_fin,
                    c.capacidad,
                    p.nombre AS profesor,
                    s.nombre AS sala,
                    e.nombre AS especialidad
                FROM clases c

                INNER JOIN profesores p
                    ON p.id = c.profesor_id

                INNER JOIN salas s
                    ON s.id = c.sala_id

                LEFT JOIN especialidades e
                    ON e.id = c.especialidad_id

                WHERE c.dia_semana = ?
                  AND c.hora_fin >= CURTIME()

                ORDER BY c.hora_inicio ASC
                LIMIT {$limite}";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$dia]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* =========================================
       CUENTAS Y MOROSIDAD
    ========================================= */

    private function contarMorosos(): int
    {
        $sql = "SELECT COUNT(DISTINCT alumno_id)
                FROM cuentas
                WHERE estado IN ('pendiente', 'parcial')
                  AND fecha_vencimiento IS NOT NULL
                  AND fecha_vencimiento < CURDATE()";

        return (int) $this->db
            ->query($sql)
            ->fetchColumn();
    }

    private function saldoPendiente(): int
    {
        $sql = "SELECT COALESCE(
                    SUM(monto_total - monto_pagado),
                    0
                )
                FROM cuentas
                WHERE estado IN ('pendiente', 'parcial')";

        return (int) $this->db
            ->query($sql)
            ->fetchColumn();
    }

    /* =========================================
       PAGOS
    ========================================= */

    private function contarPagosHoy(): int
    {
        return (int) $this->db
            ->query(
                "SELECT COUNT(*)
                 FROM pagos
                 WHERE DATE(fecha) = CURDATE()"
            )
            ->fetchColumn();
    }

    private function montoPagadoHoy(): int
    {
        return (int) $this->db
            ->query(
                "SELECT COALESCE(SUM(monto), 0)
                 FROM pagos
                 WHERE DATE(fecha) = CURDATE()"
            )
            ->fetchColumn();
    }

    public function ultimosPagos(
        int $limite = 5
    ): array {
        $limite = max(1, min($limite, 20));

        $sql = "SELECT
                    p.id,
                    p.monto,
                    p.fecha,
                    p.metodo,
                    c.id AS cuenta_id,
                    c.periodo,
                    c.concepto,
                    a.id AS alumno_id,
                    a.nombre AS alumno
                FROM pagos p

                INNER JOIN cuentas c
                    ON c.id = p.cuenta_id

                INNER JOIN alumnos a
                    ON a.id = c.alumno_id

                ORDER BY p.fecha DESC, p.id DESC
                LIMIT {$limite}";

        return $this->db
            ->query($sql)
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    /* =========================================
       TAREAS
    ========================================= */

    private function contarTareas(
        int $usuarioId,
        string $rol,
        string $estado
    ): int {
        $sql = "SELECT COUNT(*)
                FROM tareas
                WHERE estado = :estado";

        $params = [
            'estado' => $estado,
        ];

        if ($rol !== 'administrador') {
            $sql .= " AND (
                        creador_id = :creador_id
                        OR responsable_id = :responsable_id
                      )";

            $params['creador_id'] = $usuarioId;
            $params['responsable_id'] = $usuarioId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn();
    }

    private function contarTareasVencidas(
        int $usuarioId,
        string $rol
    ): int {
        $sql = "SELECT COUNT(*)
                FROM tareas
                WHERE estado != 'finalizada'
                  AND fecha_limite IS NOT NULL
                  AND fecha_limite < NOW()";

        $params = [];

        if ($rol !== 'administrador') {
            $sql .= " AND (
                        creador_id = :creador_id
                        OR responsable_id = :responsable_id
                      )";

            $params['creador_id'] = $usuarioId;
            $params['responsable_id'] = $usuarioId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn();
    }

    public function proximasTareas(
        int $usuarioId,
        string $rol,
        int $limite = 6
    ): array {
        $limite = max(1, min($limite, 20));

        $sql = "SELECT
                    t.*,
                    creador.nombre AS creador_nombre,
                    responsable.nombre AS responsable_nombre
                FROM tareas t

                INNER JOIN usuarios creador
                    ON creador.id = t.creador_id

                LEFT JOIN usuarios responsable
                    ON responsable.id = t.responsable_id

                WHERE t.estado != 'finalizada'";

        $params = [];

        if ($rol !== 'administrador') {
            $sql .= " AND (
                        t.creador_id = :creador_id
                        OR t.responsable_id = :responsable_id
                      )";

            $params['creador_id'] = $usuarioId;
            $params['responsable_id'] = $usuarioId;
        }

        $sql .= " ORDER BY
                    CASE t.prioridad
                        WHEN 'alta' THEN 1
                        WHEN 'media' THEN 2
                        WHEN 'baja' THEN 3
                    END,
                    CASE
                        WHEN t.fecha_limite IS NULL THEN 1
                        ELSE 0
                    END,
                    t.fecha_limite ASC,
                    t.creado_en DESC
                  LIMIT {$limite}";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* =========================================
       FECHA Y SALUDO
    ========================================= */

    public function saludo(): string
    {
        $hora = (int) date('H');

        if ($hora < 12) {
            return 'Buenos días';
        }

        if ($hora < 20) {
            return 'Buenas tardes';
        }

        return 'Buenas noches';
    }

    public function fechaLarga(): string
    {
        $dias = [
            1 => 'lunes',
            2 => 'martes',
            3 => 'miércoles',
            4 => 'jueves',
            5 => 'viernes',
            6 => 'sábado',
            7 => 'domingo',
        ];

        $meses = [
            1 => 'enero',
            2 => 'febrero',
            3 => 'marzo',
            4 => 'abril',
            5 => 'mayo',
            6 => 'junio',
            7 => 'julio',
            8 => 'agosto',
            9 => 'septiembre',
            10 => 'octubre',
            11 => 'noviembre',
            12 => 'diciembre',
        ];

        return ucfirst($dias[(int) date('N')])
            . ' '
            . date('j')
            . ' de '
            . $meses[(int) date('n')]
            . ' de '
            . date('Y');
    }

    private function diaSemanaActual(): ?string
    {
        return match ((int) date('N')) {
            1 => 'lunes',
            2 => 'martes',
            3 => 'miercoles',
            4 => 'jueves',
            5 => 'viernes',
            6 => 'sabado',
            default => null,
        };
    }
}
