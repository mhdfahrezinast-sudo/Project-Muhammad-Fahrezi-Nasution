<?php
include "../koneksi.php";
header('Content-Type: application/json');

// Menerima request dari Javascript
$input = json_decode(file_get_contents('php://input'), true);

if (isset($input['id_tipe'])) {
    $id_tipe = mysqli_real_escape_string($conn, $input['id_tipe']);
    
    // Hitung kamar yang statusnya 1 (Tersedia) berdasarkan tipe
    $query = mysqli_query($conn, "SELECT COUNT(id_kamar) as sisa FROM kamar WHERE id_tipe = '$id_tipe' AND status = 1");
    $hasil = mysqli_fetch_assoc($query);
    
    echo json_encode([
        "status" => "success", 
        "sisa_kamar" => $hasil['sisa'],
        "pesan" => "Pengecekan berhasil"
    ]);
} else {
    echo json_encode(["status" => "error", "pesan" => "Data tidak lengkap"]);
}
?>