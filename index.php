<?php
// (Task 1b: State and Session)
// Mulai session di paling atas file.
session_start();

// Sederhanakan routing berdasarkan parameter 'page'
// http://localhost/tugas_pabwe/index.php?page=home
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

switch ($page) {
    case 'home':
        // (Task 1a: Praktek Routing)
        require_once 'controller/HomeController.php';
        $controller = new HomeController();
        $controller->index();
        break;

    case 'login':
        // (Task 1b: Routing untuk Login)
        require_once 'controller/LoginController.php';
        $controller = new LoginController();
        $controller->index(); // Tampilkan form login
        break;

    case 'proses_login':
        // (Task 1b: Routing untuk proses data login)
        require_once 'controller/LoginController.php';
        $controller = new LoginController();
        $controller->prosesLogin();
        break;
        
    case 'logout':
        require_once 'controller/LoginController.php';
        $controller = new LoginController();
        $controller->logout();
        break;

    default:
        // Halaman jika rute tidak ditemukan
        http_response_code(404);
        echo "Halaman tidak ditemukan.";
        break;
}
?>