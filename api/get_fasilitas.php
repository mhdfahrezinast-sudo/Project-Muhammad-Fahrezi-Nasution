<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include '../koneksi.php'; 

$query = "SELECT * FROM fasilitas_hotel";
$result = mysqli_query($conn, $query);
$response = array();

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $response[] = $row;
    }
    echo json_encode(["status" => "success", "data" => $response]);
} else {
    echo json_encode(["status" => "error", "pesan" => "Belum ada data fasilitas."]);
}
?>