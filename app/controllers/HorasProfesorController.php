<?php

class HorasProfesorController
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function configuracionActual()
    {
        $stmt = $this->db->query(
            "SELECT *
             FROM configuracion_remuneraciones
             WHERE activa = 1
             ORDER BY id DESC
             LIMIT 1"
        );

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function index($periodo)
    {
        $sql = "SELECT
                    h.*,
                    p.nombre AS profesor,
                    a.nombre AS alumno
                FROM horas_profesor_detalle h
                INNER JOIN profesores p ON p.id = h.profesor_id
                LEFT JOIN alumnos a ON a.id = h.alumno_id
                WHERE h.periodo = ?
                ORDER BY p.nombre ASC, h.descripcion ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$periodo]);

        return $stmt;
    }

    public function resumenPorProfesor($periodo)
    {
        $sql = "SELECT
                    h.profesor_id,
                    p.nombre AS profesor,
                    SUM(h.monto_programado) AS monto_programado,
                    SUM(h.monto_pagado) AS monto_pagado
                FROM horas_profesor_detalle h
                INNER JOIN profesores p ON p.id = h.profesor_id
                WHERE h.periodo = ?
                GROUP BY h.profesor_id, p.nombre
                ORDER BY p.nombre ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$periodo]);

        return $stmt;
    }

    public function detallePorProfesor($profesor_id, $periodo)
    {
        $sql = "SELECT
                    h.*,
                    p.nombre AS profesor,
                    a.nombre AS alumno
                FROM horas_profesor_detalle h
                INNER JOIN profesores p ON p.id = h.profesor_id
                LEFT JOIN alumnos a ON a.id = h.alumno_id
                WHERE h.profesor_id = ?
                AND h.periodo = ?
                ORDER BY h.descripcion ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            (int) $profesor_id,
            $periodo
        ]);

        return $stmt;
    }

    public function find($id)
    {
        $sql = "SELECT
                    h.*,
                    p.nombre AS profesor,
                    a.nombre AS alumno
                FROM horas_profesor_detalle h
                INNER JOIN profesores p ON p.id = h.profesor_id
                LEFT JOIN alumnos a ON a.id = h.alumno_id
                WHERE h.id = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([(int) $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function ajustar($data)
    {
        $id = (int) $data['id'];
        $montoPagado = (int) ($data['monto_pagado'] ?? 0);
        $motivo = $data['motivo_ajuste'] ?? null;

        $detalle = $this->find($id);

        if (!$detalle) {
            return false;
        }

        if ($montoPagado < 0) {
            die("❌ El monto pagado no puede ser negativo.");
        }

        if ($montoPagado > (int) $detalle['monto_programado']) {
            die("❌ El monto pagado no puede superar el monto programado.");
        }

        $sql = "UPDATE horas_profesor_detalle SET
                    monto_pagado = :monto_pagado,
                    ajustada = 1,
                    motivo_ajuste = :motivo_ajuste
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'monto_pagado' => $montoPagado,
            'motivo_ajuste' => $motivo
        ]);
    }

    public function generarPeriodo($periodo)
    {
        $config = $this->configuracionActual();

        if (!$config) {
            die("❌ No existe configuración de remuneraciones activa.");
        }

        $valorBase = (int) $config['valor_hora_clase'];

        $sql = "SELECT
                    c.id AS clase_id,
                    c.profesor_id,
                    a.id AS alumno_id,
                    a.nombre AS alumno
                FROM clases c
                INNER JOIN clase_alumnos ca ON ca.clase_id = c.id
                INNER JOIN alumnos a ON a.id = ca.alumno_id
                WHERE c.tipo = 'individual'
                ORDER BY c.profesor_id, a.nombre ASC";

        $stmt = $this->db->query($sql);
        $individuales = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($individuales as $c) {
            $this->insertarDetalleSiNoExiste([
                'profesor_id' => $c['profesor_id'],
                'clase_id' => $c['clase_id'],
                'alumno_id' => $c['alumno_id'],
                'periodo' => $periodo,
                'descripcion' => $c['alumno'],
                'monto_programado' => $valorBase,
                'monto_pagado' => $valorBase,
                'valor_base' => $valorBase
            ]);
        }

        $sql = "SELECT
                    profesor_id,
                    COUNT(*) AS cantidad_grupales
                FROM clases
                WHERE tipo = 'grupal'
                GROUP BY profesor_id";

        $stmt = $this->db->query($sql);
        $grupales = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($grupales as $g) {
            $cantidad = (int) $g['cantidad_grupales'];
            $monto = $cantidad * $valorBase;

            $this->insertarDetalleSiNoExiste([
                'profesor_id' => $g['profesor_id'],
                'clase_id' => null,
                'alumno_id' => null,
                'periodo' => $periodo,
                'descripcion' => 'Clases grupales',
                'monto_programado' => $monto,
                'monto_pagado' => $monto,
                'valor_base' => $valorBase
            ]);
        }

        return true;
    }

    private function insertarDetalleSiNoExiste($data)
    {
        $sql = "SELECT COUNT(*)
                FROM horas_profesor_detalle
                WHERE profesor_id = ?
                AND periodo = ?
                AND descripcion = ?
                AND (
                    alumno_id = ?
                    OR (alumno_id IS NULL AND ? IS NULL)
                )";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            (int) $data['profesor_id'],
            $data['periodo'],
            $data['descripcion'],
            $data['alumno_id'],
            $data['alumno_id']
        ]);

        if ((int) $stmt->fetchColumn() > 0) {
            return false;
        }

        $sql = "INSERT INTO horas_profesor_detalle
            (profesor_id, clase_id, alumno_id, periodo, descripcion,
             monto_programado, monto_pagado, valor_base)
            VALUES
            (:profesor_id, :clase_id, :alumno_id, :periodo, :descripcion,
             :monto_programado, :monto_pagado, :valor_base)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'profesor_id' => (int) $data['profesor_id'],
            'clase_id' => !empty($data['clase_id']) ? (int) $data['clase_id'] : null,
            'alumno_id' => !empty($data['alumno_id']) ? (int) $data['alumno_id'] : null,
            'periodo' => $data['periodo'],
            'descripcion' => $data['descripcion'],
            'monto_programado' => (int) $data['monto_programado'],
            'monto_pagado' => (int) $data['monto_pagado'],
            'valor_base' => (int) $data['valor_base']
        ]);
    }
}
