<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Beranda</title>
    
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        
        /* (BARU) Container untuk link Home di KIRI ATAS */
        .home-container {
            position: absolute;
            top: 10px;
            left: 10px;
        }
        
        /* Container untuk link Logout di KANAN ATAS */
        .logout-container {
            position: absolute;
            top: 10px;
            right: 10px; 
        }
        
        
        
        /* (BARU) Styling untuk tombol Home (Biru) */
        

        /* Konten utama */
        .content {
            padding: 20px;
            /* Beri jarak dari atas agar tidak tertimpa tombol */
            padding-top: 60px; 
        }
    </style>
</head>
<body>

    <div class="home-container">
        <a href="index.php?page=home">Home</a>
    </div>

    <div class="logout-container">
        <a href="index.php?page=logout">Logout</a>
    </div>

    <div class="content">
        <h1>Beranda</h1>
        <hr>
        
        <h2><?php echo $pesan; ?></h2>
    </div>

</body>
</html>