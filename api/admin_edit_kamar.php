<?php
session_start();
include '../koneksi.php';

$id_kamar = mysqli_real_escape_string($conn, $_POST['id_kamar']);
$nomor_kamar = mysqli_real_escape_string($conn, $_POST['nomor_kamar']);
$id_tipe = mysqli_real_escape_string($conn, $_POST['id_tipe']);

$query = "UPDATE kamar SET nomor_kamar='$nomor_kamar', id_tipe='$id_tipe' WHERE id_kamar='$id_kamar'";
mysqli_query($conn, $query);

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
        mysqli_query($conn, "UPDATE kamar SET gambar='$nama_file' WHERE id_kamar='$id_kamar'");
    }
}

echo "SUKSES";
?>