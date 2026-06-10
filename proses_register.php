<?php
include "koneksi.php"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = $_POST['password'];
    $confirm_pass = $_POST['confirm_password'];
    $nomor_telepon = mysqli_real_escape_string($conn, $_POST['nomor_telepon']);

    if ($pass !== $confirm_pass) {
        die("Error: Password dan Konfirmasi Password tidak cocok!");
    }

    $query_cek = "SELECT id_pelanggan FROM pelanggan WHERE email = '$email'";
    $hasil_cek = mysqli_query($conn, $query_cek);

    if (mysqli_num_rows($hasil_cek) > 0) {
        die("Error: Email sudah terdaftar! Gunakan email lain.");
    }

    $password_aman = password_hash($pass, PASSWORD_BCRYPT);

    $sql = "INSERT INTO pelanggan (nama, email, password, nomor_telepon) 
            VALUES ('$nama', '$email', '$password_aman', '$nomor_telepon')";
    
    $jalankan = mysqli_query($conn, $sql);

    if ($jalankan) {
        header("Location: login.php");
        exit;
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($conn);
    }
}
?>