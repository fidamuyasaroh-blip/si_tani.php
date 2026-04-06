<?php
session_start();
if (!isset($_SESSION['username'])) { header("Location: index.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Katalog Alat - TERRALEASE</title>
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
                <li><a href="Proses/logout.php" style="color: #ffcdd2;">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main class="container mt-5 mb-5">
        <header class="text-center mb-5">
            <h1 class="fw-bold">Katalog Alat Modern</h1>
            <p class="text-muted">Pilih alat terbaik untuk lahan Anda</p>
        </header>

        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <article class="card h-100 shadow-sm">
                    <img src="https://pennyu.co.id/wp-content/uploads/2025/01/896.jpg" class="card-img-top" alt="Traktor">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Traktor Modern</h5>
                        <p class="card-text text-secondary">Alat mekanis untuk mengolah tanah.</p>
                        <a href="detail.php?alat=traktor" class="btn btn-success mt-auto">Lihat Detail</a>
                    </div>
                </article>
            </div>

             </div>

            <div class="col-md-6 col-lg-4">
                <article class="card h-100 shadow-sm">
                    <img src="https://pennyu.co.id/wp-content/uploads/2025/01/seeder.jpg" class="card-img-top" alt="Mesin Penanam Padi (Seeder)">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Seeder</h5>
                        <p class="card-text text-secondary">Mesin presisi untuk menanam benih padi dengan jarak yang teratur.</p>
                        <a href="detail.html?alat=seeder" class="btn btn-success mt-auto">Lihat Detail</a>
                    </div>
                </article>
            </div>

            <div class="col-md-6 col-lg-4">
                <article class="card h-100 shadow-sm">
                    <img src="https://pennyu.co.id/wp-content/uploads/2025/01/Mesin-pertanian-modern.jpg" class="card-img-top" alt="Combine Harvester">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Combine Harvester</h5>
                        <p class="card-text text-secondary">Mesin pemanen multifungsi untuk padi, jagung, dan gandum dalam satu langkah.</p>
                        <a href="detail.html?alat=combine" class="btn btn-success mt-auto">Lihat Detail</a>
                    </div>
                </article>
            </div>

            <div class="col-md-6 col-lg-4">
                <article class="card h-100 shadow-sm">
                    <img src="https://pennyu.co.id/wp-content/uploads/2025/01/Cultivator.jpg" class="card-img-top" alt="Cultivator Tanah Kering">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Cultivator</h5>
                        <p class="card-text text-secondary">Alat khusus untuk mengolah lahan kering atau lahan yang tidak tergenang air.</p>
                        <a href="detail.html?alat=cultivator" class="btn btn-success mt-auto">Lihat Detail</a>
                    </div>
                </article>
            </div>

            <div class="col-md-6 col-lg-4">
                <article class="card h-100 shadow-sm">
                    <img src="https://pennyu.co.id/wp-content/uploads/2025/01/6062.jpg" class="card-img-top" alt="Sensor Tanah Smart Farming">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Sensor Tanah</h5>
                        <p class="card-text text-secondary">Teknologi sensor untuk memantau kelembapan, pH, dan nutrisi kondisi tanah.</p>
                        <a href="detail.html?alat=sensor" class="btn btn-success mt-auto">Lihat Detail</a>
                    </div>
                </article>
            </div>

            <div class="col-md-6 col-lg-4">
                <article class="card h-100 shadow-sm">
                    <img src="https://pennyu.co.id/wp-content/uploads/2025/01/Fertilizer-Spreader.jpg" class="card-img-top" alt="Fertilizer Spreader">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Fertilizer Spreader</h5>
                        <p class="card-text text-secondary">Mesin mekanis untuk menyebarkan pupuk secara merata ke seluruh area lahan.</p>
                        <a href="detail.html?alat=fertilizer" class="btn btn-success mt-auto">Lihat Detail</a>
                    </div>
                </article>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
            </div>
    </main>
</body>
</html>