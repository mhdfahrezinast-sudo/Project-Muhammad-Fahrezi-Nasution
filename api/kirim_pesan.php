<?php
include '../koneksi.php';

if (!$conn) {
    echo '<div style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 8px; text-align: center; font-weight: bold;">Gagal terhubung ke database. Cek koneksi.php!</div>';
    exit;
}

$nama   = isset($_POST['nama']) ? trim($_POST['nama']) : '';
$email  = isset($_POST['email']) ? trim($_POST['email']) : '';
$subjek = isset($_POST['subjek']) ? trim($_POST['subjek']) : '';
$pesan  = isset($_POST['pesan']) ? trim($_POST['pesan']) : '';

if (empty($nama) || empty($email) || empty($pesan)) {
    echo '<div style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 8px; text-align: center; font-weight: bold;">Mohon lengkapi seluruh bidang formulir!</div>';
    exit;
}

$nama   = mysqli_real_escape_string($conn, $nama);
$email  = mysqli_real_escape_string($conn, $email);
$subjek = mysqli_real_escape_string($conn, $subjek);
$pesan  = mysqli_real_escape_string($conn, $pesan);

$query = "INSERT INTO pesan_bantuan (nama, email, subjek, pesan) VALUES ('$nama', '$email', '$subjek', '$pesan')";

if (mysqli_query($conn, $query)) {
    echo '<div style="background-color: #d4edda; color: #155724; padding: 12px; border-radius: 8px; text-align: center; font-weight: bold;">Pesan Anda berhasil dikirim ke database!</div>';
} else {
    echo '<div style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 8px; text-align: center; font-weight: bold;">Error MySQL: ' . mysqli_error($conn) . '</div>';
}
?>