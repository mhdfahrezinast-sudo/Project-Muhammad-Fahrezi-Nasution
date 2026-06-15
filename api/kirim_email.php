<?php
// Izinkan akses API
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include '../koneksi.php'; // Panggil koneksi database

// Tangkap data dari AJAX (Frontend)
$nama = $_POST['nama'] ?? '';
$email_pengirim = $_POST['email'] ?? '';
$subjek = $_POST['subjek'] ?? '';
$pesan = $_POST['pesan'] ?? '';

// Validasi sederhana
if (empty($nama) || empty($email_pengirim) || empty($pesan)) {
    echo json_encode(["status" => "error", "pesan" => "Mohon lengkapi semua data."]);
    exit;
}

// Amankan input dari serangan SQL Injection
$nama = mysqli_real_escape_string($conn, $nama);
$email_pengirim = mysqli_real_escape_string($conn, $email_pengirim);
$subjek = mysqli_real_escape_string($conn, $subjek);
$pesan = mysqli_real_escape_string($conn, $pesan);

// Query untuk menyimpan pesan ke database MySQL
$query = "INSERT INTO pesan_bantuan (nama, email, subjek, pesan) 
          VALUES ('$nama', '$email_pengirim', '$subjek', '$pesan')";

if (mysqli_query($conn, $query)) {
    // Jika berhasil masuk database, kirim respon sukses ke layar!
    echo json_encode(["status" => "success", "pesan" => "Pesan Anda berhasil dikirim! Tim kami akan segera merespons."]);
} else {
    // Jika gagal masuk database
    echo json_encode(["status" => "error", "pesan" => "Terjadi kesalahan sistem. Pesan gagal disimpan."]);
}
?>