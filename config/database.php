<?php

require_once __DIR__ . '/env.php';

class Database
{
    private $host;
    private $db_name;
    private $username;
    private $password;
    private $charset;

    public $conn;

    public function __construct()
    {
        $this->host = $_ENV['DB_HOST'] ?? '127.0.0.1';
        $this->db_name = $_ENV['DB_NAME'] ?? '';
        $this->username = $_ENV['DB_USER'] ?? '';
        $this->password = $_ENV['DB_PASSWORD'] ?? '';
        $this->charset = $_ENV['DB_CHARSET'] ?? 'utf8';
    }

    public function getConnection()
    {
        $this->conn = null;

        try {

            $dsn = sprintf(
                "mysql:host=%s;dbname=%s;charset=%s",
                $this->host,
                $this->db_name,
                $this->charset
            );

            $this->conn = new PDO(
                $dsn,
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        } catch (PDOException $exception) {

            die("Error de conexión a la base de datos: " . $exception->getMessage());
        }

        return $this->conn;
    }
}
