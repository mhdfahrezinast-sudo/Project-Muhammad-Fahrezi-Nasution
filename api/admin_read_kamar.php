<?php
include '../koneksi.php';

$query = "SELECT k.id_kamar, k.nomor_kamar, k.status, k.gambar, t.id_tipe, t.nama_tipe, t.harga_per_malam, t.fasilitas 
          FROM kamar k 
          JOIN tipe_kamar t ON k.id_tipe = t.id_tipe 
          ORDER BY k.nomor_kamar ASC";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $harga = number_format($row['harga_per_malam'], 0, ',', '.');
        $badge = ($row['status'] == 1) ? '<span class="badge badge-tersedia">Tersedia</span>' : '<span class="badge badge-terisi">Terisi</span>';
        
        echo '<tr>';
        echo '  <td><strong>' . htmlspecialchars($row['nomor_kamar']) . '</strong></td>';
        echo '  <td>' . htmlspecialchars($row['nama_tipe']) . '<br><small>Rp ' . $harga . '</small></td>';
        echo '  <td class="td-fasilitas">' . htmlspecialchars($row['fasilitas']) . '</td>';
        echo '  <td>' . $badge . '</td>';
        echo '  <td class="td-aksi">';
        echo '      <a href="admin_kamar_edit.php?id='.$row['id_kamar'].'" class="btn-edit" style="text-decoration:none;"><i class="fa-solid fa-pen"></i> Edit</a>';
        echo '      <button type="button" class="btn-hapus" onclick="hapusKamar('.$row['id_kamar'].')"><i class="fa-solid fa-trash"></i> Hapus</button>';
        echo '  </td>';
        echo '</tr>';
    }
} else {
    echo '<tr><td colspan="5" class="text-center">Tidak ada data kamar.</td></tr>';
}
?>