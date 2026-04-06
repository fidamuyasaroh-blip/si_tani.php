<?php
session_start();
if (isset($_SESSION['username'])) {
    header("Location: home.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - TERRALEASE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="card p-4 shadow-lg" style="width: 100%; max-width: 400px; border-radius: 1rem;">
            <h3 class="text-center fw-bold mb-4">Login TERRALEASE</h3>
            
            <?php if(isset($_GET['pesan']) && $_GET['pesan'] == "gagal"): ?>
                <div class="alert alert-danger small">Username atau Password salah!</div>
            <?php endif; ?>

            <form action="Proses/prosesLogin.php" method="POST">
                <div class="form-floating mb-3">
                    <input type="text" name="username" class="form-control" id="username" placeholder="Username" required>
                    <label for="username">Username</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="password" name="password" class="form-control" id="password" placeholder="Password" required>
                    <label for="password">Kata Sandi</label>
                </div>
                <button type="submit" class="btn btn-success w-100 mb-3 shadow-sm">Masuk Sekarang</button>
                <p class="text-center small">Belum punya akun? <a href="register.php" class="text-success fw-bold">Daftar</a></p>
            </form>
        </div>
    </div>
</body>
</html>