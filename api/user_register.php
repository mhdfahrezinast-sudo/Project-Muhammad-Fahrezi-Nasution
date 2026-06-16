<?php
session_start();
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { exit; }

$nama     = mysqli_real_escape_string($conn, $_POST['nama']);
$email    = mysqli_real_escape_string($conn, $_POST['email']);
$telepon  = mysqli_real_escape_string($conn, $_POST['telepon']);
$password = $_POST['password'];

$cek_email = mysqli_query($conn, "SELECT email FROM pelanggan WHERE email = '$email'");
if (mysqli_num_rows($cek_email) > 0) {
    echo "ERROR: Alamat email sudah terdaftar. Silakan gunakan email lain atau login.";
    exit;
}

$password_hashed = password_hash($password, PASSWORD_DEFAULT);

$query = "INSERT INTO pelanggan (nama, email, nomor_telepon, password) VALUES ('$nama', '$email', '$telepon', '$password_hashed')";

if (mysqli_query($conn, $query)) {
    echo "SUKSES";
} else {
    echo "ERROR: Gagal mendaftarkan akun. " . mysqli_error($conn);
}
?>