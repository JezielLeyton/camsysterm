<?php

class UsuarioController
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function index()
    {
        return $this->db->query(
            "SELECT id, nombre, usuario, email, rol, activo, ultimo_login, creado_en
             FROM usuarios
             ORDER BY nombre ASC"
        );
    }

    public function find($id)
    {
        $stmt = $this->db->prepare(
            "SELECT *
             FROM usuarios
             WHERE id = ?"
        );

        $stmt->execute([(int) $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function store($data)
    {
        $passwordHash = password_hash($data['password'], PASSWORD_DEFAULT);

        $sql = "INSERT INTO usuarios
                (nombre, usuario, email, password_hash, rol, activo)
                VALUES
                (:nombre, :usuario, :email, :password_hash, :rol, :activo)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'nombre' => $data['nombre'],
            'usuario' => $data['usuario'],
            'email' => $data['email'] ?? null,
            'password_hash' => $passwordHash,
            'rol' => $data['rol'],
            'activo' => (int) ($data['activo'] ?? 1),
        ]);
    }

    public function update($data)
    {
        $sql = "UPDATE usuarios SET
                    nombre = :nombre,
                    usuario = :usuario,
                    email = :email,
                    rol = :rol,
                    activo = :activo
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => (int) $data['id'],
            'nombre' => $data['nombre'],
            'usuario' => $data['usuario'],
            'email' => $data['email'] ?? null,
            'rol' => $data['rol'],
            'activo' => (int) ($data['activo'] ?? 1),
        ]);
    }

    public function cambiarPassword($id, $password)
    {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->db->prepare(
            "UPDATE usuarios
             SET password_hash = ?
             WHERE id = ?"
        );

        return $stmt->execute([
            $passwordHash,
            (int) $id
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare(
            "DELETE FROM usuarios
             WHERE id = ?"
        );

        return $stmt->execute([(int) $id]);
    }
}
