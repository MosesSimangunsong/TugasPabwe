<?php
session_start();

// Default page sekarang 'login'
$page = isset($_GET['page']) ? $_GET['page'] : 'login';

switch ($page) {
    case 'home':
        // Ini adalah halaman 'Hello World' setelah login
        require_once 'controller/HomeController.php';
        $controller = new HomeController();
        $controller->index();
        break;

    case 'login':
        // Halaman login
        require_once 'controller/LoginController.php';
        $controller = new LoginController();
        $controller->index();
        break;

    case 'proses_login':
        // Proses data login
        require_once 'controller/LoginController.php';
        $controller = new LoginController();
        $controller->prosesLogin();
        break;
        
    case 'logout':
        require_once 'controller/LoginController.php';
        $controller = new LoginController();
        $controller->logout();
        break;

    // --- RUTE BARU UNTUK REGISTRASI ---
    case 'register':
        // Tampilkan form registrasi
        require_once 'controller/RegisterController.php';
        $controller = new RegisterController();
        $controller->index();
        break;
        
    case 'proses_register':
        // Proses data registrasi
        require_once 'controller/RegisterController.php';
        $controller = new RegisterController();
        $controller->prosesRegister();
        break;
    // --- AKHIR RUTE BARU ---

    default:
        http_response_code(404);
        echo "Halaman tidak ditemukan.";
        break;
}
?>