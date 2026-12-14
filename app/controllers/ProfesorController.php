<?php

class ProfesorController
{

    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    /* =========================
       LISTAR
    ========================= */
    public function index($pagina = 1, $porPagina = 20)
    {
        $offset = ($pagina - 1) * $porPagina;

        $sql = "SELECT * FROM profesores
            ORDER BY id DESC
            LIMIT $porPagina OFFSET $offset";

        return $this->db->query($sql);
    }

    public function totalProfesores()
    {
        $stmt = $this->db->query("SELECT COUNT(*) AS total FROM profesores");
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    /* =========================
       CREAR PROFESOR
    ========================= */
    public function store($data)
    {

        $sql = "INSERT INTO profesores 
            (rut, nombre, direccion, telefono, email)
            VALUES (:rut, :nombre, :direccion, :telefono, :email)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'rut' => $data['rut'] ?? null,
            'nombre' => $data['nombre'] ?? null,
            'direccion' => $data['direccion'] ?? null,
            'telefono' => $data['telefono'] ?? null,
            'email' => $data['email'] ?? null
        ]);
    }

    /* =========================
       BUSCAR
    ========================= */
    public function find($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM profesores WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /* =========================
       ACTUALIZAR
    ========================= */
    public function update($data)
    {

        $sql = "UPDATE profesores 
            SET rut = :rut,
                nombre = :nombre,
                direccion = :direccion,
                telefono = :telefono,
                email = :email
            WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $data['id'],
            'rut' => $data['rut'] ?? null,
            'nombre' => $data['nombre'] ?? null,
            'direccion' => $data['direccion'] ?? null,
            'telefono' => $data['telefono'] ?? null,
            'email' => $data['email'] ?? null
        ]);
    }
    /* =========================
       ELIMINAR
    ========================= */
    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM profesores WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /* =========================
       ESPECIALIDADES
    ========================= */

    public function listarEspecialidades()
    {
        return $this->db->query("SELECT * FROM especialidades ORDER BY nombre");
    }

    public function asignarEspecialidad($profesor_id, $especialidad_id)
    {

        $sql = "SELECT COUNT(*) FROM profesor_especialidad 
            WHERE profesor_id = ? AND especialidad_id = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$profesor_id, $especialidad_id]);

        if ($stmt->fetchColumn() == 0) {
            $sql = "INSERT INTO profesor_especialidad (profesor_id, especialidad_id) VALUES (?, ?)";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$profesor_id, $especialidad_id]);
        }

        return false;
    }

    public function quitarEspecialidad($profesor_id, $especialidad_id)
    {
        $sql = "DELETE FROM profesor_especialidad
                WHERE profesor_id = ? AND especialidad_id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$profesor_id, $especialidad_id]);
    }

    public function getEspecialidadesProfesor($profesor_id)
    {

        $sql = "SELECT e.id, e.nombre
            FROM especialidades e
            INNER JOIN profesor_especialidad pe 
                ON pe.especialidad_id = e.id
            WHERE pe.profesor_id = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$profesor_id]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function personalLaboral($profesor_id)
    {

        $stmt = $this->db->prepare(
            "SELECT *
         FROM personal
         WHERE profesor_id = ?
         LIMIT 1"
        );

        $stmt->execute([$profesor_id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function guardarPersonalLaboral($profesor, $data)
    {
        $personal = $this->personalLaboral($profesor['id']);

        if (empty($data['tipo_pago'])) {
            return false;
        }

        $calculo = $this->calcularContrato($data);

        if ($personal) {
            $sql = "UPDATE personal SET
                nombre = :nombre,
                rut = :rut,
                telefono = :telefono,
                email = :email,
                cargo = 'profesor',
                tipo_pago = :tipo_pago,

                sueldo_base = :sueldo_base,
                gratificacion_porcentaje = :gratificacion_porcentaje,
                salud_porcentaje = :salud_porcentaje,
                seguro_cesantia_porcentaje = :seguro_cesantia_porcentaje,
                afp_id = :afp_id,

                imponible_contrato = :imponible_contrato,
                liquido_contrato = :liquido_contrato,
                monto_fijo = :monto_fijo,

                horario = :horario,
                activo = :activo,
                observacion = :observacion
            WHERE profesor_id = :profesor_id";
        } else {
            $sql = "INSERT INTO personal
            (nombre, rut, telefono, email, cargo, tipo_pago, profesor_id,
             sueldo_base, gratificacion_porcentaje, salud_porcentaje, seguro_cesantia_porcentaje, afp_id,
             imponible_contrato, liquido_contrato, monto_fijo,
             horario, activo, observacion)
            VALUES
            (:nombre, :rut, :telefono, :email, 'profesor', :tipo_pago, :profesor_id,
             :sueldo_base, :gratificacion_porcentaje, :salud_porcentaje, :seguro_cesantia_porcentaje, :afp_id,
             :imponible_contrato, :liquido_contrato, :monto_fijo,
             :horario, :activo, :observacion)";
        }

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'nombre' => $profesor['nombre'],
            'rut' => $profesor['rut'] ?? null,
            'telefono' => $profesor['telefono'] ?? null,
            'email' => $profesor['email'] ?? null,
            'profesor_id' => (int) $profesor['id'],
            'tipo_pago' => $data['tipo_pago'],

            'sueldo_base' => (int) ($data['sueldo_base'] ?? 0),
            'gratificacion_porcentaje' => (float) ($data['gratificacion_porcentaje'] ?? 25),
            'salud_porcentaje' => (float) ($data['salud_porcentaje'] ?? 7),
            'seguro_cesantia_porcentaje' => (float) ($data['seguro_cesantia_porcentaje'] ?? 0.6),
            'afp_id' => !empty($data['afp_id']) ? (int) $data['afp_id'] : null,

            'imponible_contrato' => $calculo['imponible_contrato'],
            'liquido_contrato' => $calculo['liquido_contrato'],
            'monto_fijo' => (int) ($data['monto_fijo'] ?? 0),

            'horario' => $data['horario_laboral'] ?? null,
            'activo' => $data['activo_laboral'] ?? 1,
            'observacion' => $data['observacion_laboral'] ?? null
        ]);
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
}
