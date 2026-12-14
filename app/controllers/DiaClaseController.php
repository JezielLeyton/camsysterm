<?php

class DiaClaseController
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
             FROM dias_clases
             ORDER BY orden ASC"
        );
    }

    public function find($id)
    {
        $stmt = $this->db->prepare(
            "SELECT *
             FROM dias_clases
             WHERE id = ?"
        );

        $stmt->execute([(int)$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($data)
    {
        $sql = "UPDATE dias_clases SET
                    nombre = :nombre,
                    orden = :orden,
                    activo = :activo
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => (int)$data['id'],
            'nombre' => $data['nombre'],
            'orden' => (int)$data['orden'],
            'activo' => (int)($data['activo'] ?? 0)
        ]);
    }
}
