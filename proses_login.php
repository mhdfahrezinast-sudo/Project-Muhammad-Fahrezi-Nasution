<?php
session_start();
include "koneksi.php"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Input ini bisa berisi 'Username Admin' atau 'Email Pelanggan'
    $input_login = mysqli_real_escape_string($conn, $_POST['email']); 
    $pass = $_POST['password'];

    // 1. CEK KE TABEL ADMIN TERLEBIH DAHULU
    $query_admin = "SELECT * FROM admin WHERE username = '$input_login'";
    $hasil_admin = mysqli_query($conn, $query_admin);

    if (mysqli_num_rows($hasil_admin) === 1) {
        $data_admin = mysqli_fetch_assoc($hasil_admin);
        
        // Verifikasi Password Admin
        if (password_verify($pass, $data_admin['password'])) {
            // Set session khusus Admin
            $_SESSION['admin_login'] = true;
            $_SESSION['id_admin'] = $data_admin['id_admin'];
            $_SESSION['nama_admin'] = $data_admin['nama_admin'];

            header("Location: admin_reservasi.php");
            exit;
        } else {
            die("<script>alert('Error: Password Admin salah!'); window.history.back();</script>");
        }
    } 

    // 2. JIKA BUKAN ADMIN, CEK KE TABEL PELANGGAN
    $query_user = "SELECT * FROM pelanggan WHERE email = '$input_login'";
    $hasil_user = mysqli_query($conn, $query_user);

    if (mysqli_num_rows($hasil_user) === 1) {
        $data_pelanggan = mysqli_fetch_assoc($hasil_user);
        
        // Verifikasi Password User
        if (password_verify($pass, $data_pelanggan['password'])) {
            // Set session khusus User
            $_SESSION['login'] = true;
            $_SESSION['id_pelanggan'] = $data_pelanggan['id_pelanggan'];
            $_SESSION['nama_tamu'] = $data_pelanggan['nama'];

            header("Location: homeuser.php");
            exit;
        } else {
            die("<script>alert('Error: Password Pelanggan salah!'); window.history.back();</script>");
        }
    } else {
        die("<script>alert('Error: Akun tidak ditemukan di sistem kami!'); window.history.back();</script>");
    }
}
?>