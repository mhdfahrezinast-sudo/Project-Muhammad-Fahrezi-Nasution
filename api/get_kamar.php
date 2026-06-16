<?php
session_start();
include '../koneksi.php';

$sudah_login = isset($_SESSION['login']) && $_SESSION['login'] === true;
$tipe = isset($_GET['tipe']) ? mysqli_real_escape_string($conn, $_GET['tipe']) : '';

if (!empty($tipe)) {
    $query = "SELECT k.id_kamar, k.nomor_kamar, k.status, k.gambar, t.nama_tipe, t.harga_per_malam 
              FROM kamar k 
              JOIN tipe_kamar t ON k.id_tipe = t.id_tipe 
              WHERE t.nama_tipe = '$tipe' 
              ORDER BY k.nomor_kamar ASC";
              
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        while ($room = mysqli_fetch_assoc($result)) {
            $folder = strtolower(str_replace(' ', '', $room['nama_tipe']));
            $imgPath = 'asset/kamar/' . $folder . '/' . $room['gambar'];
            $hargaFormat = number_format($room['harga_per_malam'], 0, ',', '.');

            echo '<div class="room-card">';
            echo '    <img src="' . $imgPath . '" alt="' . htmlspecialchars($room['nama_tipe']) . '">';
            echo '    <h3>Room ' . htmlspecialchars($room['nomor_kamar']) . '</h3>';
            echo '    <p>Rp ' . $hargaFormat . ' / malam</p>';

            if ($room['status'] == 1) {
                if ($sudah_login) {
                    echo '    <a href="booking.php?id_kamar=' . $room['id_kamar'] . '" class="btn-card btn-available">Pesan</a>';
                } else {
                    echo '    <a href="login.php" class="btn-card btn-login-required">Login untuk Pesan</a>';
                }
            } else {
                echo '    <button class="btn-card btn-unavailable" disabled>Tidak Tersedia</button>';
            }
            echo '</div>';
        }
    } else {
        echo '<p>Tidak ada kamar kelas ini yang tersedia.</p>';
    }
}
?>