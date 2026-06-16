<?php
include '../koneksi.php';

$query = "SELECT r.*, k.nomor_kamar 
          FROM reservasi r 
          LEFT JOIN detail_reservasi dr ON r.id_reservasi = dr.id_reservasi 
          LEFT JOIN kamar k ON dr.id_kamar = k.id_kamar 
          ORDER BY r.id_reservasi DESC";

$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $no = 1;
    while ($row = mysqli_fetch_assoc($result)) {
        $total_bayar = number_format($row['total_bayar'], 0, ',', '.');
        
        $status = $row['status_reservasi']; 
        if ($status == 'Selesai') {
            $badge = '<span class="badge" style="background:#48bb78; color:white; padding:4px 8px; border-radius:4px;">Selesai</span>';
        } else if ($status == 'Batal' || $status == 'Dibatalkan') {
            $badge = '<span class="badge" style="background:#e53e3e; color:white; padding:4px 8px; border-radius:4px;">Batal</span>';
        } else {
            $badge = '<span class="badge" style="background:#ecc94b; color:black; padding:4px 8px; border-radius:4px;">' . htmlspecialchars($status) . '</span>';
        }

        $no_kamar = $row['nomor_kamar'] ? 'Room ' . htmlspecialchars($row['nomor_kamar']) : '<i style="color:red;">Belum ada kamar</i>';

        echo '<tr>';
        echo '  <td>' . $no++ . '</td>';
        echo '  <td><strong>' . htmlspecialchars($row['nama_tamu']) . '</strong><br><small>' . htmlspecialchars($row['email_tamu']) . '</small></td>';
        echo '  <td>' . $no_kamar . '</td>';
        echo '  <td><span class="date-badge in" style="color:#2b6cb0; font-weight:bold;">In: ' . htmlspecialchars($row['tanggal_check_in']) . '</span><br><span class="date-badge out" style="color:#c53030; font-weight:bold;">Out: ' . htmlspecialchars($row['tanggal_check_out']) . '</span></td>';
        echo '  <td><strong>Rp ' . $total_bayar . '</strong><br><small>('.htmlspecialchars($row['status_pembayaran']).')</small></td>';
        echo '  <td>' . $badge . '</td>';
        echo '</tr>';
    }
} else {
    echo '<tr><td colspan="6" class="text-center" style="padding: 30px;">Belum ada riwayat transaksi.</td></tr>';
}
?>