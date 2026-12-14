<?php

class ApoderadoController
{

    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function index($pagina = 1, $porPagina = 20)
    {
        $offset = ($pagina - 1) * $porPagina;

        $sql = "SELECT * FROM apoderados
            ORDER BY id DESC
            LIMIT $porPagina OFFSET $offset";

        return $this->db->query($sql);
    }

    public function totalApoderados()
    {
        $stmt = $this->db->query("SELECT COUNT(*) AS total FROM apoderados");
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function store($data)
    {

        $sql = "INSERT INTO apoderados (rut, nombre, telefono, email, direccion)
                VALUES (:rut, :nombre, :telefono, :email, :direccion)";

        $stmt = $this->db->prepare($sql);

        $params = [
            'rut' => $data['rut'],
            'nombre' => $data['nombre'],
            'telefono' => $data['telefono'],
            'email' => $data['email'],
            'direccion' => $data['direccion']
        ];

        return $stmt->execute($params);
    }

    public function find($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM apoderados WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($data)
    {

        $sql = "UPDATE apoderados 
                SET rut=:rut, nombre=:nombre, telefono=:telefono, email=:email, direccion=:direccion
                WHERE id=:id";

        $stmt = $this->db->prepare($sql);

        $params = [
            'id' => $data['id'],
            'rut' => $data['rut'],
            'nombre' => $data['nombre'],
            'telefono' => $data['telefono'],
            'email' => $data['email'],
            'direccion' => $data['direccion']
        ];

        return $stmt->execute($params);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM apoderados WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
