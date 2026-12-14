<?php

class SalaController
{

    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function index()
    {
        return $this->db->query("SELECT * FROM salas ORDER BY id DESC");
    }

    public function store($data)
    {
        $sql = "INSERT INTO salas (nombre, permite_grupal)
                VALUES (:nombre, :permite_grupal)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'nombre' => $data['nombre'],
            'permite_grupal' => isset($data['permite_grupal']) ? 1 : 0
        ]);
    }

    public function find($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM salas WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($data)
    {
        $sql = "UPDATE salas 
                SET nombre = :nombre,
                    permite_grupal = :permite_grupal
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $data['id'],
            'nombre' => $data['nombre'],
            'permite_grupal' => isset($data['permite_grupal']) ? 1 : 0
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM salas WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
