<?php
include '../koneksi.php';

$query = "SELECT * FROM fasilitas_hotel";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    while ($fas = mysqli_fetch_assoc($result)) {
        $imgPath = (strpos($fas['gambar'], 'http') === 0) ? $fas['gambar'] : 'asset/home1/' . $fas['gambar'];
        
        echo '<div class="card">';
        echo '    <div class="card-img-wrapper">';
        echo '        <img src="' . $imgPath . '" alt="' . htmlspecialchars($fas['nama_fasilitas']) . '">';
        echo '    </div>';
        echo '    <div class="card-body">';
        echo '        <div class="card-title">';
        echo '            <span class="material-symbols-outlined">' . htmlspecialchars($fas['ikon']) . '</span>';
        echo '            <h3>' . htmlspecialchars($fas['nama_fasilitas']) . '</h3>';
        echo '        </div>';
        echo '        <p>' . htmlspecialchars($fas['deskripsi']) . '</p>';
        echo '    </div>';
        echo '</div>';
    }
} else {
    echo '<p style="text-align: center; width: 100%;">Belum ada data fasilitas hotel.</p>';
}
?>