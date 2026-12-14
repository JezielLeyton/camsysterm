<?php

class AlumnoController
{

    private $db;
    private $table = "alumnos";

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function index($pagina = 1, $porPagina = 20, $busqueda = null)
    {
        $offset = ($pagina - 1) * $porPagina;

        $sql = "SELECT *
            FROM alumnos
            WHERE 1=1";

        $params = [];

        if (!empty($busqueda)) {
            $sql .= " AND nombre LIKE ?";
            $params[] = "%{$busqueda}%";
        }

        $sql .= " ORDER BY nombre ASC
              LIMIT $porPagina OFFSET $offset";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt;
    }

    public function store($data)
    {

        $sql = "INSERT INTO alumnos
        (rut, nombre, email, telefono, direccion,
         fecha_inicio, descuento, matricula_pagada)
        VALUES
        (:rut, :nombre, :email, :telefono, :direccion,
         :fecha_inicio, :descuento, :matricula_pagada)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'rut' => $data['rut'],
            'nombre' => $data['nombre'],
            'email' => $data['email'],
            'telefono' => $data['telefono'],
            'direccion' => $data['direccion'],
            'fecha_inicio' => $data['fecha_inicio'] ?: null,
            'descuento' => $data['descuento'] ?: 0,
            'matricula_pagada' => $data['matricula_pagada'] ?? 0
        ]);
    }

    public function find($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM alumnos WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($data)
    {

        $sql = "UPDATE alumnos SET
        rut = :rut,
        nombre = :nombre,
        email = :email,
        telefono = :telefono,
        direccion = :direccion,
        fecha_inicio = :fecha_inicio,
        descuento = :descuento,
        matricula_pagada = :matricula_pagada
    WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $data['id'],
            'rut' => $data['rut'],
            'nombre' => $data['nombre'],
            'email' => $data['email'],
            'telefono' => $data['telefono'],
            'direccion' => $data['direccion'],
            'fecha_inicio' => $data['fecha_inicio'] ?: null,
            'descuento' => $data['descuento'] ?: 0,
            'matricula_pagada' => $data['matricula_pagada']
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM alumnos WHERE id = ?");
        return $stmt->execute([$id]);
    }
    public function getApoderados($alumno_id)
    {
        $sql = "SELECT ap.*
            FROM apoderados ap
            INNER JOIN alumno_apoderado aa ON ap.id = aa.apoderado_id
            WHERE aa.alumno_id = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$alumno_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllApoderados()
    {
        $sql = "SELECT * FROM apoderados ORDER BY nombre ASC";
        return $this->db->query($sql);
    }

    public function asignarApoderado($alumno_id, $apoderado_id, $principal = 0)
    {

        if ($principal == 1) {
            $stmt = $this->db->prepare(
                "UPDATE alumno_apoderado
             SET principal = 0
             WHERE alumno_id = ?"
            );
            $stmt->execute([$alumno_id]);
        }

        $sql = "INSERT INTO alumno_apoderado (alumno_id, apoderado_id, principal)
            VALUES (?, ?, ?)";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$alumno_id, $apoderado_id, $principal]);
    }

    public function eliminarApoderado($alumno_id, $apoderado_id)
    {
        $sql = "DELETE FROM alumno_apoderado
            WHERE alumno_id = ? AND apoderado_id = ?";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$alumno_id, $apoderado_id]);
    }
    public function clasesDelAlumno($alumno_id)
    {

        $sql = "SELECT c.*, 
                   p.nombre AS profesor,
                   s.nombre AS sala,
                   e.nombre AS especialidad
            FROM clases c
            INNER JOIN clase_alumnos ca ON ca.clase_id = c.id
            INNER JOIN profesores p ON p.id = c.profesor_id
            INNER JOIN salas s ON s.id = c.sala_id
            LEFT JOIN especialidades e ON e.id = c.especialidad_id
            WHERE ca.alumno_id = ?
            ORDER BY c.dia_semana, c.hora_inicio";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$alumno_id]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getDetalle($id)
    {

        // Alumno
        $stmt = $this->db->prepare("SELECT * FROM alumnos WHERE id = ?");
        $stmt->execute([$id]);
        $alumno = $stmt->fetch(PDO::FETCH_ASSOC);

        // Clases
        $sql = "SELECT c.*, 
                   p.nombre AS profesor,
                   s.nombre AS sala,
                   e.nombre AS especialidad
            FROM clase_alumnos ca
            INNER JOIN clases c ON c.id = ca.clase_id
            INNER JOIN profesores p ON p.id = c.profesor_id
            INNER JOIN salas s ON s.id = c.sala_id
            LEFT JOIN especialidades e ON e.id = c.especialidad_id
            WHERE ca.alumno_id = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $clases = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Cuentas
        $stmt = $this->db->prepare("SELECT * FROM cuentas WHERE alumno_id = ?");
        $stmt->execute([$id]);
        $cuentas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Pagos
        $sql = "SELECT p.* 
            FROM pagos p
            INNER JOIN cuentas c ON c.id = p.cuenta_id
            WHERE c.alumno_id = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $pagos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        // Apoderados
        $sql = "SELECT ap.*
        FROM apoderados ap
        INNER JOIN alumno_apoderado aa ON aa.apoderado_id = ap.id
        WHERE aa.alumno_id = ?
        ORDER BY ap.nombre ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $apoderados = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return [
            'alumno' => $alumno,
            'clases' => $clases,
            'cuentas' => $cuentas,
            'pagos' => $pagos,
            'apoderados' => $apoderados
        ];
    }
    public function estadoCuenta($alumno_id, $anio = null)
    {

        if (!$anio) {
            $anio = date('Y');
        }

        $stmt = $this->db->prepare("SELECT * FROM alumnos WHERE id = ?");
        $stmt->execute([$alumno_id]);
        $alumno = $stmt->fetch(PDO::FETCH_ASSOC);

        $sql = "SELECT *
            FROM cuentas
            WHERE alumno_id = ?
            AND periodo LIKE ?
            ORDER BY periodo ASC, concepto ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$alumno_id, $anio . '-%']);
        $cuentas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $total_cargado = 0;
        $total_pagado = 0;
        $saldo_total = 0;

        foreach ($cuentas as $c) {
            $total_cargado += $c['monto_total'];
            $total_pagado += $c['monto_pagado'];
            $saldo_total += ($c['monto_total'] - $c['monto_pagado']);
        }

        return [
            'alumno' => $alumno,
            'cuentas' => $cuentas,
            'anio' => $anio,
            'total_cargado' => $total_cargado,
            'total_pagado' => $total_pagado,
            'saldo_total' => $saldo_total
        ];
    }
    public function suspensionesDelAlumno($alumno_id)
    {

        $sql = "SELECT *
            FROM suspensiones_alumnos
            WHERE alumno_id = ?
            ORDER BY fecha_inicio DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$alumno_id]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function crearSuspension($data)
    {

        $sql = "INSERT INTO suspensiones_alumnos
            (alumno_id, fecha_inicio, fecha_fin, motivo, estado, creada_por, observacion)
            VALUES
            (:alumno_id, :fecha_inicio, :fecha_fin, :motivo, :estado, :creada_por, :observacion)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'alumno_id' => $data['alumno_id'],
            'fecha_inicio' => $data['fecha_inicio'],
            'fecha_fin' => $data['fecha_fin'],
            'motivo' => $data['motivo'] ?? null,
            'estado' => $data['estado'] ?? 'programada',
            'creada_por' => $data['creada_por'] ?? 'Administrador',
            'observacion' => $data['observacion'] ?? null
        ]);
    }

    public function eliminarSuspension($id, $alumno_id)
    {

        $stmt = $this->db->prepare(
            "DELETE FROM suspensiones_alumnos
         WHERE id = ?
         AND alumno_id = ?"
        );

        return $stmt->execute([$id, $alumno_id]);
    }
    public function suspensionActiva($alumno_id)
    {

        $sql = "SELECT *
            FROM suspensiones_alumnos
            WHERE alumno_id = ?
            AND fecha_inicio <= CURDATE()
            AND fecha_fin >= CURDATE()
            ORDER BY fecha_inicio DESC
            LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$alumno_id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function totalAlumnos($busqueda = null)
    {
        $sql = "SELECT COUNT(*) total
            FROM alumnos
            WHERE 1=1";

        $params = [];

        if (!empty($busqueda)) {
            $sql .= " AND nombre LIKE ?";
            $params[] = "%{$busqueda}%";
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }
}
