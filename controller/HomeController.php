<?php
class HomeController {
    public function index() {
        // (Task 1b: Anti-XSS)
        // Cek apakah user sudah login, lalu amankan outputnya
        if (isset($_SESSION['nama_mahasiswa'])) {
            $nama = htmlspecialchars($_SESSION['nama_mahasiswa'], ENT_QUOTES, 'UTF-8');
            $pesan = "Selamat datang, " . $nama . "!";
        } else {
            $pesan = "Selamat datang! Silakan login.";
        }

        // Panggil view
        require_once 'view/home.php';
    }
}
?>