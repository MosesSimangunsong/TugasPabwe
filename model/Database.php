<?php
class Database {
    // DB settings - prefer environment variables for local configuration
    // You can set these in PowerShell before starting the server, e.g.
    // $env:DB_HOST = 'localhost'; $env:DB_NAME = 'db_pabwe'; $env:DB_USERNAME = 'postgres'; $env:DB_PASSWORD = 'yourpass';
    private $host;
    private $db_name; // Nama DB Anda
    private $username; // DB user
    private $password; // DB password
    private $port; // Port default PostgreSQL
    public $conn;

    public function getConnection() {
        $this->conn = null;
        // Load values from environment if available, otherwise use defaults
        $this->host = getenv('DB_HOST') ?: 'localhost';
        $this->port = getenv('DB_PORT') ?: '5432';
        $this->db_name = getenv('DB_NAME') ?: 'db_pabwe';
        $this->username = getenv('DB_USERNAME') ?: 'postgres';
        $this->password = getenv('DB_PASSWORD') ?: 'postgres';

        // (Task 1b: DB Connection)
        // Menggunakan driver 'pgsql' untuk PostgreSQL
        $dsn = "pgsql:host=" . $this->host . ";port=" . $this->port . ";dbname=" . $this->db_name;
        
        try {
            $this->conn = new PDO($dsn, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            // Do not leak credentials; show clear error message for debugging
            echo "Connection error: " . $exception->getMessage();
            $this->conn = null;
        }
        return $this->conn;
    }
}
?>