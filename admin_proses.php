<?php
session_start();
include "koneksi.php";

// 1. KEAMANAN: Pastikan hanya Admin yang bisa mengeksekusi file ini
if (!isset($_SESSION['admin_login']) || $_SESSION['admin_login'] !== true) {
    echo "<script>alert('Akses Ditolak! Anda bukan Admin.'); window.location.href='login.php';</script>";
    exit;
}

// 2. Pastikan request dikirim melalui form (POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: admin_reservasi.php");
    exit;
}

$id_reservasi = mysqli_real_escape_string($conn, $_POST['id_reservasi']);
$aksi = mysqli_real_escape_string($conn, $_POST['aksi']);

// 3. AMBIL DATA TERKINI DARI DATABASE (Untuk divalidasi silang)
$query_cek = mysqli_query($conn, "SELECT status_pembayaran, status_reservasi FROM reservasi WHERE id_reservasi = '$id_reservasi'");
if (mysqli_num_rows($query_cek) == 0) {
    echo "<script>alert('Data reservasi tidak ditemukan!'); window.location.href='admin_reservasi.php';</script>";
    exit;
}
$data_validasi = mysqli_fetch_assoc($query_cek);

// 4. LOGIKA EKSEKUSI BERDASARKAN TOMBOL
switch ($aksi) {
    
    case 'konfirmasi_cash':
        // Cek: Apakah benar belum dibayar?
        if ($data_validasi['status_pembayaran'] == 'Lunas') {
            echo "<script>alert('Pesanan ini sudah dikonfirmasi lunas sebelumnya!'); window.location.href='admin_reservasi.php';</script>";
            exit;
        }

        $query = "UPDATE reservasi SET status_pembayaran = 'Lunas' WHERE id_reservasi = '$id_reservasi'";
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Pembayaran Cash berhasil dikonfirmasi! Tamu sekarang bisa Check-in.'); window.location.href='admin_reservasi.php';</script>";
        } else {
            echo "<script>alert('Gagal mengupdate status pembayaran.'); window.history.back();</script>";
        }
        break;

    case 'checkin':
        // Cek: Harus lunas dulu sebelum Check-in!
        if ($data_validasi['status_pembayaran'] != 'Lunas') {
            echo "<script>alert('GAGAL: Tamu belum menyelesaikan tagihan pembayaran!'); window.location.href='admin_reservasi.php';</script>";
            exit;
        }

        $query = "UPDATE reservasi SET status_reservasi = 'Check-in' WHERE id_reservasi = '$id_reservasi'";
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Tamu berhasil di-Check-in!'); window.location.href='admin_reservasi.php';</script>";
        } else {
            echo "<script>alert('Gagal memproses Check-in.'); window.history.back();</script>";
        }
        break;

    case 'checkout':
        // Cek: Harus Check-in dulu sebelum bisa Check-out!
        if ($data_validasi['status_reservasi'] != 'Check-in') {
            echo "<script>alert('GAGAL: Tamu belum melakukan Check-in!'); window.location.href='admin_reservasi.php';</script>";
            exit;
        }

        // Mulai Transaksi karena akan mengupdate 2 tabel sekaligus
        mysqli_begin_transaction($conn);
        try {
            // A. Cari tahu kamar mana yang dipakai
            $query_kamar = mysqli_query($conn, "SELECT id_kamar FROM detail_reservasi WHERE id_reservasi = '$id_reservasi'");
            if(mysqli_num_rows($query_kamar) == 0) throw new Exception("Data kamar tidak ditemukan.");
            
            $data_kamar = mysqli_fetch_assoc($query_kamar);
            $id_kamar = $data_kamar['id_kamar'];

            // B. Ubah status reservasi menjadi Selesai (Agar masuk ke halaman History)
            $update_reservasi = mysqli_query($conn, "UPDATE reservasi SET status_reservasi = 'Selesai' WHERE id_reservasi = '$id_reservasi'");
            if (!$update_reservasi) throw new Exception("Gagal menyelesaikan pesanan.");

            // C. Buka kembali kamar tersebut agar bisa disewa orang lain
            $update_kamar = mysqli_query($conn, "UPDATE kamar SET status = 1 WHERE id_kamar = '$id_kamar'");
            if (!$update_kamar) throw new Exception("Gagal membebaskan kamar.");

            // Simpan permanen
            mysqli_commit($conn);
            echo "<script>alert('Tamu berhasil Check-out! Pesanan dipindahkan ke Riwayat Transaksi dan Kamar kembali tersedia untuk disewa.'); window.location.href='admin_reservasi.php';</script>";
            
        } catch (Exception $e) {
            mysqli_rollback($conn);
            echo "<script>alert('Terjadi kesalahan sistem: " . $e->getMessage() . "'); window.history.back();</script>";
        }
        break;

    default:
        echo "<script>alert('Aksi tidak dikenali sistem!'); window.location.href='admin_reservasi.php';</script>";
        break;
}
?>