<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Login</title>
</head>
<body>
    <h1>Form Login</h1>
    <nav>
        <a href="index.php?page=login">Login</a> | 
        <a href="index.php?page=register">Register</a>
    </nav>
    <hr>
    
    <?php 
    if (isset($error_message)) {
        echo '<p style="color:red;">' . htmlspecialchars($error_message) . '</p>';
    }
    if (isset($_GET['register']) && $_GET['register'] == 'success') {
        echo '<p style="color:green;">Registrasi berhasil! Silakan login.</p>';
    }
    ?>

    <form action="index.php?page=proses_login" method="POST">
        <div>
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
        </div>
        <div>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div>
            <button type="submit">Login</button>
        </div>
    </form>
    <hr>
    <p>Belum punya akun? <a href="index.php?page=register">Daftar di sini</a></p>
</body>
</html>