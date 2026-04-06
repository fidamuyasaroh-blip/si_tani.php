<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Alat Pertanian</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body class="bg-light">
    <?php include 'header.php'; ?>
    <div class="container py-5">
        <div class="mb-4">
            <a href="daftar_alat.php" class="btn btn-outline-secondary btn-sm">
                &larr; Kembali ke Daftar
            </a>
        </div>

        <div class="card shadow-lg border-0 mx-auto" style="max-width: 900px; border-radius: 15px; overflow: hidden;">
            
            <div class="ratio ratio-16x9 bg-white">
                <img id="gambarAlat" src="" alt="Gambar Alat Pertanian" style="object-fit: contain;">
            </div>

            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h2 id="namaAlat" class="fw-bold mb-0 text-dark"></h2>
                    <span id="stok" class="badge bg-info text-dark p-2"></span>
                </div>

                <hr>

                <div class="row g-4 mt-2">
                    <div class="col-lg-7">
                        <h5 class="fw-bold">Deskripsi Produk</h5>
                        <p id="deskripsi" class="text-muted lh-lg"></p>
                    </div>

                    <div class="col-lg-5">
                        <div class="p-4 bg-light rounded-3 border">
                            <div class="mb-3">
                                <small class="text-uppercase text-secondary fw-semibold">Biaya Sewa</small>
                                <h3 id="harga" class="text-success fw-bold mb-0"></h3>
                                <small class="text-muted">per hari</small>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <a href="pinjam.html" class="btn btn-success btn-lg fw-bold shadow-sm">
                                    Pinjam Sekarang
                                </a>
                                <button class="btn btn-outline-success">
                                    Tambah ke Favorit
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>

</body>
</html>