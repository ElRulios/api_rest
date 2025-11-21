<?php
class Database {
    private $host = '127.0.0.1';
    private $port = '3307';
    private $db   = 'api_rest';
    private $user = 'root';
    private $pass = '';
    private $charset = 'utf8mb4';
    private $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    public $conn;

    public function getConnection() {
        try {
            $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->db};charset={$this->charset}";
            $this->conn = new PDO($dsn, $this->user, $this->pass, $this->options);
        } catch (PDOException $e) {
            echo "Error en la conexión: " . $e->getMessage();
            $this->conn = null;
        }
        return $this->conn;
    }
}
?>
