<?php
session_start();
include '../Server/koneksi.php';

$user = $_POST['username'];
$pass = $_POST['password'];

$query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$user'");
$data = mysqli_fetch_assoc($query);

if ($data) {
    // Cek password (pakai password_verify karena di register kita pakai password_hash)
    if (password_verify($pass, $data['password'])) {
    // Login sukses
        $_SESSION['username'] = $data['username'];
        header("Location: ../home.php");
    } else {
        echo "<script>alert('Password Salah!'); window.location='../index.php';</script>";
    }
} else {
    echo "<script>alert('Username tidak ditemukan!'); window.location='../index.php';</script>";
}
?>