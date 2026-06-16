<?php
session_start();
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { exit; }

$email    = mysqli_real_escape_string($conn, $_POST['email']);
$password = $_POST['password'];

$query = mysqli_query($conn, "SELECT * FROM pelanggan WHERE email = '$email'");

if (mysqli_num_rows($query) === 1) {
    $user = mysqli_fetch_assoc($query);
    
    if (password_verify($password, $user['password'])) {
        $_SESSION['login'] = true;
        $_SESSION['id_pelanggan'] = $user['id_pelanggan'];
        $_SESSION['nama_tamu'] = $user['nama'];
        
        echo "SUKSES";
    } else {
        echo "ERROR: Password yang Anda masukkan salah!";
    }
} else {
    echo "ERROR: Alamat email tidak ditemukan!";
}
?>