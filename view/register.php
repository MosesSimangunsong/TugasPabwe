<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Registrasi</title>
</head>
<body>
    <h1>Form Registrasi</h1>
    <nav>
        <a href="index.php?page=login">Login</a> | 
        <a href="index.php?page=register">Register</a>
    </nav>
    <hr>
    
    <?php 
    // Tampilkan pesan error jika ada (dari controller)
    if (isset($error_message)) {
        echo '<p style="color:red;">' . htmlspecialchars($error_message) . '</p>';
    }
    ?>

    <form action="index.php?page=proses_register" method="POST">
        <div>
            <label for="nama_mahasiswa">Nama Mahasiswa:</label>
            <input type="text" id="nama_mahasiswa" name="nama_mahasiswa" required>
        </div>
        <div>
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
        </div>
        <div>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div>
            <button type="submit">Daftar</button>
        </div>
    </form>
    <hr>
    <p>Sudah punya akun? <a href="index.php?page=login">Login di sini</a></p>
</body>
</html>