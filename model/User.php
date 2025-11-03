<?php
require_once 'Database.php';

class User {
    private $conn;
    private $table_name = "users";

    public $id;
    public $username;
    public $password;
    public $nama_mahasiswa;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function findByUsername($username) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE username = :username LIMIT 1";

        // (Task 1b: Security - Anti SQL Injection)
        // Menggunakan Prepared Statements
        $stmt = $this->conn->prepare($query);
        
        // (Task 1b: Security - Anti XSS)
        // Bersihkan username sebelum binding (meskipun PDO sudah aman)
        $username = htmlspecialchars(strip_tags($username));
        
        // Bind parameter
        $stmt->bindParam(':username', $username);
        
        $stmt->execute();
        return $stmt;
    }
}
?>