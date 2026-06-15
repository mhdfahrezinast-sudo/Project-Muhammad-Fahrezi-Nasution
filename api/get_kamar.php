<?php
// Izinkan akses API (CORS) dan set output sebagai JSON murni
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include '../koneksi.php'; // Mundur 1 folder untuk ambil koneksi.php

// Query ambil data
$query = "SELECT k.id_kamar, k.nomor_kamar, k.status, k.gambar, t.nama_tipe, t.harga_per_malam 
          FROM kamar k 
          JOIN tipe_kamar t ON k.id_tipe = t.id_tipe 
          ORDER BY t.nama_tipe ASC, k.nomor_kamar ASC";

$result = mysqli_query($conn, $query);
$response = array();

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $response[] = $row;
    }
    // Output JSON ke Frontend
    echo json_encode(["status" => "success", "data" => $response]);
} else {
    echo json_encode(["status" => "error", "pesan" => "Belum ada data kamar."]);
}
?>