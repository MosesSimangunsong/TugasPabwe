<?php
class Database {
    private $host = "localhost";
    private $db_name = "db_pabwe"; // Ganti dengan nama DB Anda
    private $username = "postgre"; // Ganti dengan user DB Anda
    private $password = "postgre"; // Ganti dengan password DB Anda
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        return $this->conn;
    }
}
?>