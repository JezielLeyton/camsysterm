<?php

class EspecialidadController
{

    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    /* LISTAR */
    public function index()
    {
        return $this->db->query("SELECT * FROM especialidades ORDER BY nombre");
    }

    /* CREAR */
    public function store($data)
    {
        $sql = "INSERT INTO especialidades (nombre)
                VALUES (:nombre)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'nombre' => $data['nombre']
        ]);
    }

    /* BUSCAR */
    public function find($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM especialidades WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /* ACTUALIZAR */
    public function update($data)
    {
        $sql = "UPDATE especialidades 
                SET nombre = :nombre
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $data['id'],
            'nombre' => $data['nombre']
        ]);
    }

    /* ELIMINAR */
    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM especialidades WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
