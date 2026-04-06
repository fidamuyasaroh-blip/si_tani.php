<?php
include '../Server/koneksi.php';

// Pastikan nama di dalam $_POST sesuai dengan atribut 'name' di HTML
$user = $_POST['username'];
$email = $_POST['email'];
$pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

$query = "INSERT INTO users (username, email, password) VALUES ('$user', '$email', '$pass')";
$result = mysqli_query($koneksi, $query);

if ($result) {
    echo "<script>alert('Berhasil Daftar! Silakan Login'); window.location='../index.php';</script>";
} else {
    // Jika error, ini akan memunculkan pesannya
    echo "Gagal menyimpan: " . mysqli_error($koneksi);
}
?>