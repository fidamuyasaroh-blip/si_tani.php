<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>TERRALEASE - Beranda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <nav>
            <div class="logo">TERRALEASE</div>
            <ul>
                <li><a href="home.php">Beranda</a></li>
                <li><a href="daftar_alat.php">Katalog</a></li>
                <li><span style="color: white;">Halo, <?= htmlspecialchars($_SESSION['username']); ?></span></li>
                <li><a href="Proses/logout.php" style="color: #ffcdd2;">Logout</a></li>
            </ul>
        </nav>
    </header>
    
    <section class="hero">
        <div class="hero-content text-center">
            <h1>Modernisasi Pertanian Anda</h1>
            <p>Halo <strong><?= htmlspecialchars($_SESSION['username']); ?></strong>, siap untuk mengolah lahan hari ini?</p>
            <a href="daftar_alat.php" class="btn btn-success">Lihat Alat</a>
        </div>
    </section>
</body>
</html>