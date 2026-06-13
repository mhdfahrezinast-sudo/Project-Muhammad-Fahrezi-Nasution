<?php
session_start();
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: Room.php");
    exit;
}

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    echo "<script>alert('Sesi Anda telah habis. Silakan login kembali.'); window.location.href='login.php';</script>";
    exit;
}

// LANGSUNG AMBIL ID PELANGGAN DARI SESSION
$id_pelanggan = $_SESSION['id_pelanggan'];

// Tangkap input dari form
$id_kamar          = mysqli_real_escape_string($conn, $_POST['id_kamar']);
$nama_tamu         = mysqli_real_escape_string($conn, $_POST['namaLengkap']);
$email_tamu        = mysqli_real_escape_string($conn, $_POST['email']);
$telepon_tamu      = mysqli_real_escape_string($conn, $_POST['telepon']);
$checkin           = mysqli_real_escape_string($conn, $_POST['checkin']);
$checkout          = mysqli_real_escape_string($conn, $_POST['checkout']);
$metode_pembayaran = mysqli_real_escape_string($conn, $_POST['metode_pembayaran']);

// Kalkulasi Hari
$date_in  = new DateTime($checkin);
$date_out = new DateTime($checkout);

if ($date_out <= $date_in) {
    echo "<script>alert('Tanggal Check-Out minimal 1 hari setelah Check-In!'); window.history.back();</script>";
    exit;
}

$interval      = $date_in->diff($date_out);
$lama_menginap = $interval->days;

// Mulai Transaksi
mysqli_begin_transaction($conn);

try {
    $query_kamar = mysqli_query($conn, "
        SELECT k.status, t.harga_per_malam 
        FROM kamar k 
        JOIN tipe_kamar t ON k.id_tipe = t.id_tipe 
        WHERE k.id_kamar = '$id_kamar' 
        FOR UPDATE
    "); 

    if (mysqli_num_rows($query_kamar) == 0) {
        throw new Exception("Kamar tidak ditemukan.");
    }

    $kamar = mysqli_fetch_assoc($query_kamar);

    if ($kamar['status'] == 0) {
        throw new Exception("Maaf, kamar ini baru saja dipesan oleh pelanggan lain.");
    }

    $harga_saat_itu    = $kamar['harga_per_malam'];
    $total_bayar       = $lama_menginap * $harga_saat_itu;
    $status_pembayaran = "Belum Dibayar";

    // Insert ke reservasi (tanpa permintaan_khusus, ditambah metode_pembayaran)
    $query_insert_reservasi = "
        INSERT INTO reservasi 
        (id_pelanggan, nama_tamu, email_tamu, telepon_tamu, tanggal_check_in, tanggal_check_out, total_bayar, status_pembayaran, metode_pembayaran) 
        VALUES 
        ('$id_pelanggan', '$nama_tamu', '$email_tamu', '$telepon_tamu', '$checkin', '$checkout', '$total_bayar', '$status_pembayaran', '$metode_pembayaran')
    ";
    
    if (!mysqli_query($conn, $query_insert_reservasi)) {
        throw new Exception("Gagal menyimpan data reservasi.");
    }

    $id_reservasi = mysqli_insert_id($conn);

    $query_insert_detail = "
        INSERT INTO detail_reservasi (id_reservasi, id_kamar, harga_saat_itu) 
        VALUES ('$id_reservasi', '$id_kamar', '$harga_saat_itu')
    ";

    if (!mysqli_query($conn, $query_insert_detail)) {
        throw new Exception("Gagal menyimpan detail kamar.");
    }

    $query_update_kamar = "UPDATE kamar SET status = 0 WHERE id_kamar = '$id_kamar'";

    if (!mysqli_query($conn, $query_update_kamar)) {
        throw new Exception("Gagal memperbarui status kamar.");
    }

    mysqli_commit($conn);

    // 7. PENGALIHAN HALAMAN LANGSUNG KE DASHBOARD
    echo "<script>
            alert('Pemesanan berhasil! Silakan lakukan pembayaran tunai saat Anda Check-In di hotel.'); 
            window.location.href='homeuser.php'; 
          </script>";

} catch (Exception $e) {
    // 8. ROLLBACK JIKA GAGAL
    mysqli_rollback($conn);
    $pesan_error = $e->getMessage();
    echo "<script>
            alert('Terjadi Kesalahan: $pesan_error'); 
            window.history.back();
          </script>";
}
?>