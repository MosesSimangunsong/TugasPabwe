<?php
require_once 'model/User.php';

class RegisterController {

    // Menampilkan halaman registrasi (view)
    public function index() {
        // Jika sudah login, lempar ke halaman home
        if (isset($_SESSION['user_id'])) {
            header("Location: index.php?page=home");
            exit;
        }
        require_once 'view/register.php';
    }

    // Memproses data registrasi dari form
    public function prosesRegister() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            
            // Ambil data
            $username = trim($_POST['username']);
            $password = trim($_POST['password']);
            $nama_mahasiswa = trim($_POST['nama_mahasiswa']);

            // Validasi sederhana (pastikan tidak kosong)
            if (empty($username) || empty($password) || empty($nama_mahasiswa)) {
                $error_message = "Semua field wajib diisi.";
                require_once 'view/register.php';
                return;
            }

            $user = new User();

            // Cek dulu apakah username sudah ada
            try {
                $stmt = $user->findByUsername($username);
            } catch (Exception $e) {
                // Tampilkan pesan error DB yang jelas tanpa mem-fatal
                $error_message = "Database error: " . $e->getMessage();
                require_once 'view/register.php';
                return;
            }

            if ($stmt->rowCount() > 0) {
                $error_message = "Username sudah digunakan. Silakan pilih username lain.";
                require_once 'view/register.php';
            } else {
                // Jika username aman, daftarkan user baru
                try {
                    $registered = $user->register($username, $password, $nama_mahasiswa);
                } catch (Exception $e) {
                    $error_message = "Database error: " . $e->getMessage();
                    require_once 'view/register.php';
                    return;
                }

                if ($registered) {
                    // Jika sukses, redirect ke halaman login dengan pesan sukses
                    header("Location: index.php?page=login&register=success");
                    exit;
                } else {
                    $error_message = "Terjadi kesalahan saat registrasi.";
                    require_once 'view/register.php';
                }
            }
        } else {
            header("Location: index.php?page=register");
            exit;
        }
    }
}
?>