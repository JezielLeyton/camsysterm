<?php

class AfpController
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function index()
    {
        return $this->db->query(
            "SELECT *
             FROM afp
             ORDER BY activa DESC, nombre ASC"
        );
    }

    public function find($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM afp WHERE id = ?");
        $stmt->execute([(int)$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function store($data)
    {
        $sql = "INSERT INTO afp
                (nombre, porcentaje, activa)
                VALUES
                (:nombre, :porcentaje, :activa)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'nombre' => $data['nombre'],
            'porcentaje' => (float)$data['porcentaje'],
            'activa' => (int)($data['activa'] ?? 1)
        ]);
    }

    public function update($data)
    {
        $sql = "UPDATE afp SET
                    nombre = :nombre,
                    porcentaje = :porcentaje,
                    activa = :activa
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => (int)$data['id'],
            'nombre' => $data['nombre'],
            'porcentaje' => (float)$data['porcentaje'],
            'activa' => (int)($data['activa'] ?? 1)
        ]);
    }
}
