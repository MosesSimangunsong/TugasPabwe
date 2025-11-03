<?php
class Database {
    // Sesuaikan dengan setting pgAdmin Anda
    private $host = "localhost";
    private $db_name = "db_pabwe"; // Nama DB Anda
    private $username = "postgre"; // User Anda
    private $password = "postgre"; // Password Anda
    private $port = "5432"; // Port default PostgreSQL
    public $conn;

    public function getConnection() {
        $this->conn = null;
        
        // (Task 1b: DB Connection)
        // Menggunakan driver 'pgsql' untuk PostgreSQL
        $dsn = "pgsql:host=" . $this->host . ";port=" . $this->port . ";dbname=" . $this->db_name;
        
        try {
            $this->conn = new PDO($dsn, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo "Connection error: " ... $exception->getMessage();
        }
        return $this->conn;
    }
}
?>