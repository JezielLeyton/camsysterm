<?php

class PersonalController
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    private function calcularContrato($data)
    {
        $sueldoBase = (int) ($data['sueldo_base'] ?? 0);
        $gratificacionPorcentaje = (float) ($data['gratificacion_porcentaje'] ?? 25);
        $saludPorcentaje = (float) ($data['salud_porcentaje'] ?? 7);
        $cesantiaPorcentaje = (float) ($data['seguro_cesantia_porcentaje'] ?? 0.6);
        $afpId = !empty($data['afp_id']) ? (int) $data['afp_id'] : null;

        $afpPorcentaje = 0;

        if ($afpId) {
            $stmt = $this->db->prepare("SELECT porcentaje FROM afp WHERE id = ? AND activa = 1");
            $stmt->execute([$afpId]);
            $afpPorcentaje = (float) ($stmt->fetchColumn() ?: 0);
        }

        $gratificacion = $sueldoBase * ($gratificacionPorcentaje / 100);
        $imponible = $sueldoBase + $gratificacion;

        $descuentoAfp = $imponible * ($afpPorcentaje / 100);
        $descuentoSalud = $imponible * ($saludPorcentaje / 100);
        $descuentoCesantia = $imponible * ($cesantiaPorcentaje / 100);

        $liquido = $imponible - $descuentoAfp - $descuentoSalud - $descuentoCesantia;

        return [
            'imponible_contrato' => (int) round($imponible),
            'liquido_contrato' => (int) round($liquido),
        ];
    }

    public function index($busqueda = null, $cargo = null, $activo = null, $pagina = 1, $porPagina = 20)
    {
        $offset = ($pagina - 1) * $porPagina;

        $sql = "SELECT p.*, a.nombre AS afp_nombre, a.porcentaje AS afp_porcentaje
                FROM personal p
                LEFT JOIN afp a ON a.id = p.afp_id
                WHERE 1=1";

        $params = [];

        if (!empty($busqueda)) {
            $sql .= " AND p.nombre LIKE ?";
            $params[] = "%$busqueda%";
        }

        if (!empty($cargo)) {
            $sql .= " AND p.cargo = ?";
            $params[] = $cargo;
        }

        if ($activo !== null && $activo !== '') {
            $sql .= " AND p.activo = ?";
            $params[] = $activo;
        }

        $porPagina = (int) $porPagina;
        $offset = (int) $offset;

        $sql .= " ORDER BY p.cargo ASC, p.nombre ASC
                  LIMIT $porPagina OFFSET $offset";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt;
    }

    public function totalPersonal($busqueda = null, $cargo = null, $activo = null)
    {
        $sql = "SELECT COUNT(*) AS total
                FROM personal
                WHERE 1=1";

        $params = [];

        if (!empty($busqueda)) {
            $sql .= " AND nombre LIKE ?";
            $params[] = "%$busqueda%";
        }

        if (!empty($cargo)) {
            $sql .= " AND cargo = ?";
            $params[] = $cargo;
        }

        if ($activo !== null && $activo !== '') {
            $sql .= " AND activo = ?";
            $params[] = $activo;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function find($id)
    {
        $sql = "SELECT p.*, a.nombre AS afp_nombre, a.porcentaje AS afp_porcentaje
                FROM personal p
                LEFT JOIN afp a ON a.id = p.afp_id
                WHERE p.id = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([(int) $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function store($data)
    {
        $calculo = $this->calcularContrato($data);

        $sql = "INSERT INTO personal
            (nombre, rut, telefono, email, cargo, tipo_pago, profesor_id,
             sueldo_base, gratificacion_porcentaje, salud_porcentaje, seguro_cesantia_porcentaje, afp_id,
             imponible_contrato, liquido_contrato, monto_fijo, movilizacion, colacion,
             horario, activo, observacion)
            VALUES
            (:nombre, :rut, :telefono, :email, :cargo, :tipo_pago, :profesor_id,
             :sueldo_base, :gratificacion_porcentaje, :salud_porcentaje, :seguro_cesantia_porcentaje, :afp_id,
             :imponible_contrato, :liquido_contrato, :monto_fijo, :movilizacion, :colacion,
             :horario, :activo, :observacion)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'nombre' => $data['nombre'],
            'rut' => $data['rut'] ?? null,
            'telefono' => $data['telefono'] ?? null,
            'email' => $data['email'] ?? null,
            'cargo' => $data['cargo'],
            'tipo_pago' => $data['tipo_pago'],
            'profesor_id' => !empty($data['profesor_id']) ? (int) $data['profesor_id'] : null,

            'sueldo_base' => (int) ($data['sueldo_base'] ?? 0),
            'gratificacion_porcentaje' => (float) ($data['gratificacion_porcentaje'] ?? 25),
            'salud_porcentaje' => (float) ($data['salud_porcentaje'] ?? 7),
            'seguro_cesantia_porcentaje' => (float) ($data['seguro_cesantia_porcentaje'] ?? 0.6),
            'afp_id' => !empty($data['afp_id']) ? (int) $data['afp_id'] : null,

            'imponible_contrato' => $calculo['imponible_contrato'],
            'liquido_contrato' => $calculo['liquido_contrato'],
            'monto_fijo' => (int) ($data['monto_fijo'] ?? 0),
            'movilizacion' => (int) ($data['movilizacion'] ?? 0),
            'colacion' => (int) ($data['colacion'] ?? 0),

            'horario' => $data['horario'] ?? null,
            'activo' => $data['activo'] ?? 1,
            'observacion' => $data['observacion'] ?? null
        ]);
    }

    public function update($data)
    {
        $calculo = $this->calcularContrato($data);

        $sql = "UPDATE personal SET
            nombre = :nombre,
            rut = :rut,
            telefono = :telefono,
            email = :email,
            cargo = :cargo,
            tipo_pago = :tipo_pago,
            profesor_id = :profesor_id,

            sueldo_base = :sueldo_base,
            gratificacion_porcentaje = :gratificacion_porcentaje,
            salud_porcentaje = :salud_porcentaje,
            seguro_cesantia_porcentaje = :seguro_cesantia_porcentaje,
            afp_id = :afp_id,

            imponible_contrato = :imponible_contrato,
            liquido_contrato = :liquido_contrato,
            monto_fijo = :monto_fijo,
            movilizacion = :movilizacion,
            colacion = :colacion,

            horario = :horario,
            activo = :activo,
            observacion = :observacion
        WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => (int) $data['id'],
            'nombre' => $data['nombre'],
            'rut' => $data['rut'] ?? null,
            'telefono' => $data['telefono'] ?? null,
            'email' => $data['email'] ?? null,
            'cargo' => $data['cargo'],
            'tipo_pago' => $data['tipo_pago'],
            'profesor_id' => !empty($data['profesor_id']) ? (int) $data['profesor_id'] : null,

            'sueldo_base' => (int) ($data['sueldo_base'] ?? 0),
            'gratificacion_porcentaje' => (float) ($data['gratificacion_porcentaje'] ?? 25),
            'salud_porcentaje' => (float) ($data['salud_porcentaje'] ?? 7),
            'seguro_cesantia_porcentaje' => (float) ($data['seguro_cesantia_porcentaje'] ?? 0.6),
            'afp_id' => !empty($data['afp_id']) ? (int) $data['afp_id'] : null,

            'imponible_contrato' => $calculo['imponible_contrato'],
            'liquido_contrato' => $calculo['liquido_contrato'],
            'monto_fijo' => (int) ($data['monto_fijo'] ?? 0),
            'movilizacion' => (int) ($data['movilizacion'] ?? 0),
            'colacion' => (int) ($data['colacion'] ?? 0),

            'horario' => $data['horario'] ?? null,
            'activo' => $data['activo'] ?? 1,
            'observacion' => $data['observacion'] ?? null
        ]);
    }

    public function listarAfp()
    {
        return $this->db->query(
            "SELECT id, nombre, porcentaje
             FROM afp
             WHERE activa = 1
             ORDER BY nombre ASC"
        );
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM personal WHERE id = ?");
        return $stmt->execute([(int) $id]);
    }

    public function listarProfesoresDisponibles()
    {
        return $this->db->query(
            "SELECT p.*
             FROM profesores p
             LEFT JOIN personal pe ON pe.profesor_id = p.id
             WHERE pe.id IS NULL
             ORDER BY p.nombre ASC"
        );
    }

    public function listarProfesoresParaEditar($personal_id)
    {
        $sql = "SELECT p.*
                FROM profesores p
                LEFT JOIN personal pe ON pe.profesor_id = p.id
                WHERE pe.id IS NULL
                   OR pe.id = ?
                ORDER BY p.nombre ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([(int) $personal_id]);

        return $stmt;
    }
}
