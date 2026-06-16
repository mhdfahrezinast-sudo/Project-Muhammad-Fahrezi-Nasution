<?php
include '../koneksi.php';

$nomor_kamar = mysqli_real_escape_string($conn, $_POST['nomor_kamar']);
$id_tipe = mysqli_real_escape_string($conn, $_POST['id_tipe']);

$status = 1; 
$gambar = "default.jpg"; 

if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
    $nama_file = time() . '_' . $_FILES['gambar']['name'];
    $tmp_name = $_FILES['gambar']['tmp_name'];
    
    $query_tipe = mysqli_query($conn, "SELECT nama_tipe FROM tipe_kamar WHERE id_tipe = '$id_tipe'");
    $data_tipe = mysqli_fetch_assoc($query_tipe);
    $folder_tipe = strtolower(str_replace(' ', '', $data_tipe['nama_tipe']));
    
    $target_dir = "../asset/kamar/" . $folder_tipe . "/";
    
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $path_final = $target_dir . $nama_file;
    
    if(move_uploaded_file($tmp_name, $path_final)) {
        $gambar = $nama_file;
    } else {
        echo "GAGAL UPLOAD GAMBAR. Cek path direktori.";
        exit;
    }
}

$query = "INSERT INTO kamar (nomor_kamar, id_tipe, status, gambar) VALUES ('$nomor_kamar', '$id_tipe', '$status', '$gambar')";
if (mysqli_query($conn, $query)) {
    echo "SUKSES";
} else {
    echo "GAGAL: " . mysqli_error($conn);
}
?>