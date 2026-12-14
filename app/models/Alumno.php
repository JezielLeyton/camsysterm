<?php

class Alumno
{
    private $conn;
    private $table = "alumnos";

    public $id;
    public $rut;
    public $nombre;
    public $email;
    public $telefono;
    public $direccion;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // CREATE
    public function crear()
    {
        $sql = "INSERT INTO " . $this->table . "
                (rut, nombre, email, telefono, direccion)
                VALUES (:rut, :nombre, :email, :telefono, :direccion)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(":rut", $this->rut);
        $stmt->bindParam(":nombre", $this->nombre);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":telefono", $this->telefono);
        $stmt->bindParam(":direccion", $this->direccion);

        return $stmt->execute();
    }

    // READ ALL
    public function listar()
    {
        $sql = "SELECT * FROM " . $this->table . " ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt;
    }
}
