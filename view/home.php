<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Beranda</title>
</head>
<body>
    <h1>Aplikasi MVC Sederhana</h1>
    <nav>
        <a href="index.php?page=home">Home</a> | 
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="index.php?page=logout">Logout</a>
        <?php else: ?>
            <a href="index.php?page=login">Login</a>
        <?php endif; ?>
    </nav>
    <hr>
    
    <h2><?php echo $pesan; ?></h2>
</body>
</html>