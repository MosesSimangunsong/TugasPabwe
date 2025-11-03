<?php
class HomeController {
    public function index() {
        // (Task 1b: State and Session)
        // Amankan halaman ini. Jika belum login, tendang ke halaman login.
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?page=login");
            exit;
        }

        // Sesuai permintaan: tampilkan "Hello World"
        $pesan = "Hello World";

        // Panggil view
        require_once 'view/home.php';
    }
}
?>