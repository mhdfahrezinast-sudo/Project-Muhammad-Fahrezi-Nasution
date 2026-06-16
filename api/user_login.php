<?php
session_start();
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { exit; }

$email    = mysqli_real_escape_string($conn, $_POST['email']);
$password = $_POST['password'];
$query_admin = mysqli_query($conn, "SELECT * FROM admin WHERE username = '$email'");

if (mysqli_num_rows($query_admin) === 1) {
    $admin = mysqli_fetch_assoc($query_admin);
    if (password_verify($password, $admin['password'])) {
        $_SESSION['login_admin'] = true;
        $_SESSION['id_admin'] = $admin['id_admin'];     
        $_SESSION['nama_admin'] = $admin['nama_admin'];         
        
            
        echo "SUKSES_ADMIN"; 
        exit;
    } else {
        echo "ERROR: Password admin yang Anda masukkan salah!";
        exit;
    }
}

$query_pelanggan = mysqli_query($conn, "SELECT * FROM pelanggan WHERE email = '$email'");

if (mysqli_num_rows($query_pelanggan) === 1) {
    $user = mysqli_fetch_assoc($query_pelanggan);
    
    if (password_verify($password, $user['password'])) {
        $_SESSION['login'] = true;
        $_SESSION['id_pelanggan'] = $user['id_pelanggan'];
        $_SESSION['nama_tamu'] = $user['nama'];
        
        echo "SUKSES_PELANGGAN"; 
        exit;
    } else {
        echo "ERROR: Password yang Anda masukkan salah!";
        exit;
    }
} 

echo "ERROR: Alamat email tidak ditemukan!";
?>