<?php
require_once 'Database.php';

class User {
    private $conn;
    private $table_name = "users";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Fungsi untuk mencari user berdasarkan username (untuk Login)
    public function findByUsername($username) {
        if ($this->conn === null) {
            throw new Exception("Database connection not established. Check DB credentials and server status.");
        }
        $query = "SELECT * FROM " . $this->table_name . " WHERE username = :username LIMIT 1";
        $stmt = $this->conn->prepare($query);
        
        $username = htmlspecialchars(strip_tags($username));
        $stmt->bindParam(':username', $username);
        
        $stmt->execute();
        return $stmt;
    }

    // --- FUNGSI BARU UNTUK REGISTRASI ---
    public function register($username, $password, $nama_mahasiswa) {
        if ($this->conn === null) {
            throw new Exception("Database connection not established. Check DB credentials and server status.");
        }
        $query = "INSERT INTO " . $this->table_name . " (username, password, nama_mahasiswa) 
                  VALUES (:username, :password, :nama_mahasiswa)";
        
        $stmt = $this->conn->prepare($query);

        // Bersihkan data
        $username = htmlspecialchars(strip_tags($username));
        $nama_mahasiswa = htmlspecialchars(strip_tags($nama_mahasiswa));

        // (Task 1b: Encryption)
        // Hash password sebelum disimpan
        $password_hash = password_hash($password, PASSWORD_BCRYPT);

        // Bind parameters
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $password_hash);
        $stmt->bindParam(':nama_mahasiswa', $nama_mahasiswa);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>