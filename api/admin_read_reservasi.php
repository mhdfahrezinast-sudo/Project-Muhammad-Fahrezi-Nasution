<?php
include '../koneksi.php';

$query = "SELECT r.*, k.nomor_kamar 
          FROM reservasi r 
          LEFT JOIN detail_reservasi dr ON r.id_reservasi = dr.id_reservasi 
          LEFT JOIN kamar k ON dr.id_kamar = k.id_kamar 
          WHERE r.status_reservasi IN ('Menunggu', 'Check-in')
          ORDER BY r.tanggal_booking ASC";

$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $no = 1;
    while ($row = mysqli_fetch_assoc($result)) {
        $total_bayar = number_format($row['total_bayar'], 0, ',', '.');
        $no_kamar = $row['nomor_kamar'] ? 'Room ' . htmlspecialchars($row['nomor_kamar']) : '<i style="color:red;">Belum ada kamar</i>';

        $badge_bayar = ($row['status_pembayaran'] == 'Lunas') ? '<span class="badge badge-success">Lunas</span>' : '<span class="badge badge-warning" style="background:#fffaf0; color:#dd6b20; border:1px solid #fbd38d;">Belum Dibayar</span>';
        
        $badge_status = ($row['status_reservasi'] == 'Check-in') ? '<span class="badge" style="background:#3182ce; color:white;">Sedang Check-in</span>' : '<span class="badge" style="background:#edf2f7; color:#4a5568;">Menunggu</span>';

        echo '<tr>';
        echo '  <td>' . $no++ . '</td>';
        echo '  <td><strong>' . htmlspecialchars($row['nama_tamu']) . '</strong><br><small>' . htmlspecialchars($row['telepon_tamu']) . '</small></td>';
        echo '  <td>' . $no_kamar . '<br>' . $badge_status . '</td>';
        echo '  <td><span class="date-badge in">In: ' . htmlspecialchars($row['tanggal_check_in']) . '</span><span class="date-badge out">Out: ' . htmlspecialchars($row['tanggal_check_out']) . '</span></td>';
        echo '  <td><strong>Rp ' . $total_bayar . '</strong><br>' . $badge_bayar . '</td>';
        
        echo '  <td class="action-buttons">';
        if ($row['status_reservasi'] == 'Menunggu') {
            echo '      <button class="btn-action btn-checkin" onclick="prosesCheckIn('.$row['id_reservasi'].')"><i class="fa-solid fa-money-bill-wave"></i> Terima & Check-in</button>';
            echo '      <button class="btn-action btn-checkout" onclick="batalkanReservasi('.$row['id_reservasi'].')"><i class="fa-solid fa-xmark"></i> Batalkan</button>';
        } else if ($row['status_reservasi'] == 'Check-in') {
            echo '      <button class="btn-action" style="background:#48bb78; color:white;" onclick="prosesCheckOut('.$row['id_reservasi'].')"><i class="fa-solid fa-person-walking-luggage"></i> Check-out (Selesai)</button>';
        }
        echo '  </td>';
        echo '</tr>';
    }
} else {
    echo '<tr><td colspan="6" class="text-center" style="padding: 30px;">Tidak ada antrean reservasi saat ini.</td></tr>';
}
?>