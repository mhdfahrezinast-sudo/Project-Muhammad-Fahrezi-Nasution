<?php
include '../koneksi.php';

$id_kamar = mysqli_real_escape_string($conn, $_POST['id_kamar']);

$query = "DELETE FROM kamar WHERE id_kamar = '$id_kamar'";

if (mysqli_query($conn, $query)) {
    echo "SUKSES";
} else {
    echo "GAGAL: " . mysqli_error($conn);
}
?>