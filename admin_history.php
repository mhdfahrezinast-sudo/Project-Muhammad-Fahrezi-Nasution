<?php
session_start();
include "koneksi.php";

$sudah_login_admin = true; 
$nama_admin = "Administrator"; 

// 1. Tangkap Filter dari URL (Jika Admin memilih dropdown)
$filter_tipe = "";
if (isset($_GET['tipe_kamar']) && $_GET['tipe_kamar'] != "") {
    $filter_tipe = mysqli_real_escape_string($conn, $_GET['tipe_kamar']);
}

// 2. Susun Query Dinamis berdasarkan Filter
$sql = "
    SELECT r.id_reservasi, r.nama_tamu, r.tanggal_check_in, r.tanggal_check_out, 
           r.total_bayar, r.status_pembayaran, r.metode_pembayaran, r.status_reservasi,
           k.nomor_kamar, t.nama_tipe
    FROM reservasi r
    JOIN detail_reservasi dr ON r.id_reservasi = dr.id_reservasi
    JOIN kamar k ON dr.id_kamar = k.id_kamar
    JOIN tipe_kamar t ON k.id_tipe = t.id_tipe
";

// Jika filter diisi, tambahkan sintaks WHERE
if ($filter_tipe != "") {
    $sql .= " WHERE t.nama_tipe = '$filter_tipe' ";
}

// Urutkan dari transaksi terbaru
$sql .= " ORDER BY r.id_reservasi DESC";

$query_history = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - Ho-Telyu Admin</title>
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-menu">
            <a href="dashboard_admin.php" class="sidebar-item"><i class="fa-solid fa-chart-line"></i> Dashboard Admin</a>
            <a href="admin_kamar.php" class="sidebar-item"><i class="fa-solid fa-bed"></i> Kelola Kamar</a>
            <a href="admin_reservasi.php" class="sidebar-item"><i class="fa-solid fa-bell-concierge"></i> Data Reservasi</a>
            <a href="admin_history.php" class="sidebar-item active"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat Transaksi</a>
        </div>
    </aside>

    <div class="main-wrapper">
        <nav class="navbar">
            <div class="nav-left">
                <i class="fa-solid fa-bars hamburger"></i>
                <div class="logo_tel-u img"> <img src="asset/home1/LogoTelkom.png" alt="logo_telkom_university"></div>
                <div class="logo">Ho-Telyu<span> Admin</span></div>
            </div>
            <div class="nav-right">
                <?php if ($sudah_login_admin): ?>
                    <span class="user-greeting">Halo, <strong><?= $nama_admin; ?></strong></span>
                    <a href="logout.php" class="btn-logout" style="margin-left: 15px; color: red; text-decoration: none;">
                        <i class="fa-solid fa-right-from-bracket"></i> Logout
                    </a>
                <?php endif; ?>
            </div>
        </nav>

        <main class="container">
            <div class="admin-header" style="display: flex; justify-content: space-between; align-items: flex-end;">
                <div>
                    <h2 style="font-size: 24px; color: #222; margin-bottom: 8px;">Riwayat Transaksi</h2>
                    <p style="color: #4a5568; font-size: 14px;">Melihat seluruh catatan pemesanan hotel yang pernah terjadi.</p>
                </div>
                
                <form method="GET" action="admin_history.php" class="filter-form">
                    <select name="tipe_kamar" class="filter-select" onchange="this.form.submit()">
                        <option value="">Semua Tipe Kamar</option>
                        <option value="Single" <?= ($filter_tipe == 'Single') ? 'selected' : ''; ?>>Tipe Single</option>
                        <option value="Double" <?= ($filter_tipe == 'Double') ? 'selected' : ''; ?>>Tipe Double</option>
                    </select>
                </form>
            </div>

            <div class="card-table">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Tamu</th>
                            <th>Kamar (Tipe)</th>
                            <th>Jadwal Menginap</th>
                            <th>Total Pembayaran</th>
                            <th>Status Akhir</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($query_history) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($query_history)): ?>
                            <tr>
                                <td>#RES-<?= $row['id_reservasi']; ?></td>
                                <td><strong><?= htmlspecialchars($row['nama_tamu']); ?></strong></td>
                                <td>Room <?= $row['nomor_kamar']; ?> <br><small>(<?= $row['nama_tipe']; ?>)</small></td>
                                <td>
                                    <span class="date-badge in">IN: <?= $row['tanggal_check_in']; ?></span>
                                    <span class="date-badge out">OUT: <?= $row['tanggal_check_out']; ?></span>
                                </td>
                                <td>
                                    <strong style="color: #e21409;">Rp <?= number_format($row['total_bayar'], 0, ',', '.'); ?></strong>
                                    <br><small>Via <?= $row['metode_pembayaran']; ?></small>
                                </td>
                                <td>
                                    <?php if($row['status_reservasi'] == 'Selesai'): ?>
                                        <span class="badge" style="background: #e6fffa; color: #319795; border: 1px solid #b2f5ea;">Transaksi Selesai</span>
                                    <?php elseif($row['status_reservasi'] == 'Check-in'): ?>
                                        <span class="badge" style="background: #ebf8ff; color: #3182ce; border: 1px solid #90cdf4;">Sedang Menginap</span>
                                    <?php else: ?>
                                        <span class="badge badge-warning">Menunggu</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 30px; color: #718096;">Belum ada riwayat transaksi untuk pencarian ini.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </main>
    </div>

</body>
</html>