<?php
session_start();
include "koneksi.php";

// Pastikan yang mengakses adalah Admin
if (!isset($_SESSION['admin_login']) || $_SESSION['admin_login'] !== true) {
    header("Location: login_admin.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $aksi = $_POST['aksi'];

    // PROSES TAMBAH KAMAR
    if ($aksi == 'tambah') {
        $nomor_kamar = mysqli_real_escape_string($conn, $_POST['nomor_kamar']);
        $id_tipe     = mysqli_real_escape_string($conn, $_POST['id_tipe']);
        $gambar      = mysqli_real_escape_string($conn, $_POST['gambar']);
        $status      = 1; // 1 = Tersedia (Default)

        // Cek apakah nomor kamar sudah ada agar tidak duplikat
        $cek = mysqli_query($conn, "SELECT id_kamar FROM kamar WHERE nomor_kamar = '$nomor_kamar'");
        if (mysqli_num_rows($cek) > 0) {
            echo "<script>alert('Error: Nomor Kamar $nomor_kamar sudah terdaftar!'); window.location.href='admin_kamar.php';</script>";
            exit;
        }

        $query = "INSERT INTO kamar (nomor_kamar, id_tipe, status, gambar) VALUES ('$nomor_kamar', '$id_tipe', '$status', '$gambar')";
        
        if (mysqli_query($conn, $query)) {
            header("Location: admin_kamar.php");
            exit;
        } else {
            echo "Gagal menambahkan kamar: " . mysqli_error($conn);
        }
    }

    // PROSES HAPUS KAMAR
    else if ($aksi == 'hapus') {
        $id_kamar = mysqli_real_escape_string($conn, $_POST['id_kamar']);

        // Hapus dari database
        $query = "DELETE FROM kamar WHERE id_kamar = '$id_kamar'";
        
        if (mysqli_query($conn, $query)) {
            header("Location: admin_kamar.php");
            exit;
        } else {
            // Bisa jadi error karena constraint kunci tamu (sedang digunakan di riwayat reservasi)
            echo "<script>alert('Gagal menghapus! Kamar ini masih terikat dengan data riwayat reservasi tamu.'); window.location.href='admin_kamar.php';</script>";
        }
    }
}
?>