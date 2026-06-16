<?php
include '../koneksi.php';

$query_kamar = mysqli_query($conn, "SELECT COUNT(*) as total FROM kamar");
$tot_kamar = mysqli_fetch_assoc($query_kamar)['total'];

$query_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM reservasi WHERE status_reservasi IN ('Menunggu', 'Check-in')");
$tot_res = mysqli_fetch_assoc($query_res)['total'];

$query_uang = mysqli_query($conn, "SELECT SUM(total_bayar) as total FROM reservasi WHERE status_pembayaran = 'Lunas'");
$tot_uang = mysqli_fetch_assoc($query_uang)['total'];

if (!$tot_uang) $tot_uang = 0; 
$format_uang = number_format($tot_uang, 0, ',', '.');

echo '
<div class="stat-card">
    <div class="stat-icon icon-blue"><i class="fa-solid fa-door-closed"></i></div>
    <div class="stat-details">
        <h3>Total Kamar</h3>
        <p>'.$tot_kamar.' Kamar</p>
    </div>
</div>

<div class="stat-card">
    <div class="stat-icon icon-orange"><i class="fa-solid fa-clipboard-list"></i></div>
    <div class="stat-details">
        <h3>Reservasi Aktif</h3>
        <p>'.$tot_res.' Pesanan</p>
    </div>
</div>

<div class="stat-card">
    <div class="stat-icon icon-green"><i class="fa-solid fa-money-bill-wave"></i></div>
    <div class="stat-details">
        <h3>Total Pendapatan</h3>
        <p>Rp '.$format_uang.'</p>
    </div>
</div>
';
?>