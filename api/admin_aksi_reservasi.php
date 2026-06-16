<?php
include '../koneksi.php';

$id_reservasi = isset($_POST['id_reservasi']) ? mysqli_real_escape_string($conn, $_POST['id_reservasi']) : '';
$aksi = isset($_POST['aksi']) ? mysqli_real_escape_string($conn, $_POST['aksi']) : '';

if (empty($id_reservasi) || empty($aksi)) {
    echo "GAGAL: Data tidak lengkap.";
    exit;
}

if ($aksi == 'Check-in') {
    $query = "UPDATE reservasi SET status_reservasi = 'Check-in', status_pembayaran = 'Lunas' WHERE id_reservasi = '$id_reservasi'";
    if (mysqli_query($conn, $query)) { echo "SUKSES"; } else { echo "GAGAL: " . mysqli_error($conn); }

} else if ($aksi == 'Selesai') {
    mysqli_query($conn, "UPDATE reservasi SET status_reservasi = 'Selesai' WHERE id_reservasi = '$id_reservasi'");
    mysqli_query($conn, "UPDATE kamar SET status = 1 WHERE id_kamar IN (SELECT id_kamar FROM detail_reservasi WHERE id_reservasi = '$id_reservasi')");
    echo "SUKSES";

} else if ($aksi == 'Batal') {
    mysqli_query($conn, "UPDATE reservasi SET status_reservasi = 'Batal' WHERE id_reservasi = '$id_reservasi'");
    mysqli_query($conn, "UPDATE kamar SET status = 1 WHERE id_kamar IN (SELECT id_kamar FROM detail_reservasi WHERE id_reservasi = '$id_reservasi')");
    echo "SUKSES";

} else {
    echo "GAGAL: Aksi tidak dikenali.";
}
?>