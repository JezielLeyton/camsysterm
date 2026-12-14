<?php

class PrecioController
{

    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    /* =========================
    LISTAR
    ========================= */
    public function index()
    {
        return $this->db->query("SELECT * FROM precios ORDER BY tipo, frecuencia");
    }

    /* =========================
    CREAR
    ========================= */
    public function store($data)
    {

        $sql = "INSERT INTO precios (tipo, frecuencia, precio)
                VALUES (:tipo, :frecuencia, :precio)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'tipo' => $data['tipo'],
            'frecuencia' => $data['tipo'] == 'matricula' ? null : $data['frecuencia'],
            'precio' => $data['precio']
        ]);
    }

    /* =========================
    BUSCAR
    ========================= */
    public function find($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM precios WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /* =========================
    ACTUALIZAR
    ========================= */
    public function update($data)
    {

        $sql = "UPDATE precios SET
                tipo = :tipo,
                frecuencia = :frecuencia,
                precio = :precio
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $data['id'],
            'tipo' => $data['tipo'],
            'frecuencia' => $data['tipo'] == 'matricula' ? null : $data['frecuencia'],
            'precio' => $data['precio']
        ]);
    }

    /* =========================
    ELIMINAR
    ========================= */
    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM precios WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
