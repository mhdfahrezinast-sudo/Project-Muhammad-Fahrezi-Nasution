<?php
session_start();

include "koneksi.php"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass  = $_POST['password'];

    $query = "SELECT * FROM pelanggan WHERE email = '$email'";
    $hasil = mysqli_query($conn, $query);

    if (mysqli_num_rows($hasil) === 1) {
        
        $data_pelanggan = mysqli_fetch_assoc($hasil);
        if (password_verify($pass, $data_pelanggan['password'])) {
            
            $_SESSION['login'] = true;
            $_SESSION['id_pelanggan'] = $data_pelanggan['id_pelanggan'];
            $_SESSION['nama_tamu'] = $data_pelanggan['nama'];

            header("Location: homeuser.php");
            exit;

        } else {
            die("Error: Password yang kamu masukkan salah!");
        }

    } else {
        die("Error: Email tidak terdaftar di sistem kami!");
    }
}
?>