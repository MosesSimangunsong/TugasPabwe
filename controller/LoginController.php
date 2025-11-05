<?php
// Pastikan model User sudah di-include
require_once 'model/User.php';

class LoginController {

    // Menampilkan halaman login (view)
    public function index() {
        // Jika sudah login, lempar ke halaman home
        if (isset($_SESSION['user_id'])) {
            header("Location: index.php?page=home");
            exit;
        }
        require_once 'view/login.php';
    }

    // Memproses data login dari form
    public function prosesLogin() {
        // (Task 1b: Authentication & Security)
        
        // 1. Pastikan request adalah POST
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            
            // 2. Ambil data
            $username = trim($_POST['username']);
            $password = trim($_POST['password']);

            // 3. Cari user di database
            $user = new User();
            $stmt = $user->findByUsername($username);
            
            // --- LOGIKA BARU DIMULAI DI SINI ---

            if ($stmt->rowCount() == 1) {
                // User ditemukan, ambil datanya
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                
                // 4. Verifikasi password
                if (password_verify($password, $row['password'])) {
                    // (Task 1b: State and Session)
                    // 5. Password cocok! Buat session
                    $_SESSION['user_id'] = $row['id'];
                    $_SESSION['username'] = $row['username'];
                    $_SESSION['nama_mahasiswa'] = $row['nama_mahasiswa'];
                    
                    // 6. Redirect ke halaman home
                    header("Location: index.php?page=home");
                    exit;
                    
                } else {
                    // (PERUBAHAN 1) Username benar, tapi password salah
                    $error_message = "Password salah.";
                }
            } else {
                // (PERUBAHAN 2) User/Username tidak ditemukan
                $error_message = "Kredensial akun tidak ditemukan, silahkan register terlebih dahulu";
            }

            // --- AKHIR LOGIKA BARU ---

            // Jika login gagal, kembali ke form login dengan pesan error
            require_once 'view/login.php';

        } else {
            // Jika bukan POST, redirect ke halaman login
            header("Location: index.php?page=login");
            exit;
        }
    }
    
    // Fungsi untuk logout
    public function logout() {
        // (Task 1b: State and Session)
        session_destroy();
        
        // (PERBAIKAN KECIL)
        // Arahkan ke 'login', bukan 'home'.
        // Karena 'home' sekarang dilindungi, jika diarahkan ke 'home'
        // akan langsung di-redirect lagi ke 'login'.
        header("Location: index.php?page=login");
        exit;
    }
}
?>