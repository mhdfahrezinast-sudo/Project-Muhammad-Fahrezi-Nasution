<?php
// api/api_harga.php
include "../koneksi.php"; // Panggil koneksi (mundur 1 folder)

// Wajib tambahkan header ini agar browser tahu ini adalah API (JSON)
header('Content-Type: application/json');

$query = mysqli_query($conn, "SELECT nama_tipe, harga_per_malam, fasilitas FROM tipe_kamar");
$data = [];

if ($query) {
    while($row = mysqli_fetch_assoc($query)){
        $data[] = $row;
    }
    // Ubah array PHP menjadi format JSON
    echo json_encode(["status" => "success", "data" => $data]);
} else {
    echo json_encode(["status" => "error", "pesan" => "Gagal mengambil data"]);
}
?>