<?php
session_start();
include "koneksi.php";

$sudah_login_admin = true; 
$nama_admin = "Administrator"; 

$query_reservasi = mysqli_query($conn, "
    SELECT r.id_reservasi, r.nama_tamu, r.tanggal_check_in, r.tanggal_check_out, 
           r.total_bayar, r.status_pembayaran, r.metode_pembayaran, r.status_reservasi,
           k.nomor_kamar, t.nama_tipe
    FROM reservasi r
    JOIN detail_reservasi dr ON r.id_reservasi = dr.id_reservasi
    JOIN kamar k ON dr.id_kamar = k.id_kamar
    JOIN tipe_kamar t ON k.id_tipe = t.id_tipe
    WHERE r.status_reservasi != 'Selesai' 
    ORDER BY r.tanggal_booking DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Data Reservasi</title>
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-menu">
            <a href="dashboard_admin.php" class="sidebar-item"><i class="fa-solid fa-chart-line"></i> Dashboard Admin</a>
            <a href="admin_kamar.php" class="sidebar-item"><i class="fa-solid fa-bed"></i> Kelola Kamar</a>
            <a href="admin_reservasi.php" class="sidebar-item active"><i class="fa-solid fa-bell-concierge"></i> Data Reservasi</a>
            <a href="admin_history.php" class="sidebar-item"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat Transaksi</a>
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
            <div class="admin-header">
                <h2 style="font-size: 24px; color: #222; margin-bottom: 8px;">Manajemen Reservasi Tamu</h2>
                <p style="color: #4a5568; font-size: 14px; margin-bottom: 24px;">Kelola status check-in, check-out, dan konfirmasi pembayaran tunai.</p>
            </div>

            <div class="card-table">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Tamu</th>
                            <th>Kamar</th>
                            <th>Tanggal Menginap</th>
                            <th>Status Pembayaran</th>
                            <th>Status Kedatangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($query_reservasi)): ?>
                        <tr>
                            <td>#RES-<?= $row['id_reservasi']; ?></td>
                            <td><strong><?= htmlspecialchars($row['nama_tamu']); ?></strong></td>
                            <td>Room <?= $row['nomor_kamar']; ?><br><small>(<?= $row['nama_tipe']; ?>)</small></td>
                            <td>
                                <span class="date-badge in">IN: <?= $row['tanggal_check_in']; ?></span>
                                <span class="date-badge out">OUT: <?= $row['tanggal_check_out']; ?></span>
                            </td>
                            <td>
                                <?php if($row['status_pembayaran'] == 'Belum Dibayar'): ?>
                                    <span class="badge badge-warning">Belum Lunas</span>
                                <?php else: ?>
                                    <span class="badge badge-success">Lunas</span>
                                <?php endif; ?>
                                <br><small>Via <?= $row['metode_pembayaran']; ?></small>
                            </td>
                            <td>
                                <?php if(isset($row['status_reservasi']) && $row['status_reservasi'] == 'Check-in'): ?>
                                    <span class="badge" style="background: #ebf8ff; color: #3182ce; border: 1px solid #90cdf4;">Sudah Check-in</span>
                                <?php else: ?>
                                    <span class="badge" style="background: #edf2f7; color: #4a5568; border: 1px solid #e2e8f0;">Menunggu</span>
                                <?php endif; ?>
                            </td>
                            <td class="action-buttons">
                                
                                <?php if($row['status_pembayaran'] == 'Belum Dibayar' && $row['metode_pembayaran'] == 'Cash'): ?>
                                    <form action="admin_proses.php" method="POST" style="margin: 0;">
                                        <input type="hidden" name="id_reservasi" value="<?= $row['id_reservasi']; ?>">
                                        <input type="hidden" name="aksi" value="konfirmasi_cash">
                                        <button type="submit" class="btn-action btn-pay" onclick="return confirm('Konfirmasi terima uang tunai dari tamu?');">
                                            <i class="fa-solid fa-money-bill-wave"></i> Terima Uang
                                        </button>
                                    </form>
                                <?php endif; ?>

                                <?php if($row['status_pembayaran'] == 'Lunas' && (!isset($row['status_reservasi']) || $row['status_reservasi'] != 'Check-in')): ?>
                                    <form action="admin_proses.php" method="POST" style="margin: 0;">
                                        <input type="hidden" name="id_reservasi" value="<?= $row['id_reservasi']; ?>">
                                        <input type="hidden" name="aksi" value="checkin">
                                        <button type="submit" class="btn-action btn-checkin" onclick="return confirm('Proses Check-in tamu?');">
                                            <i class="fa-solid fa-door-open"></i> Check-in
                                        </button>
                                    </form>
                                <?php endif; ?>

                                <?php if(isset($row['status_reservasi']) && $row['status_reservasi'] == 'Check-in'): ?>
                                    <form action="admin_proses.php" method="POST" style="margin: 0;">
                                        <input type="hidden" name="id_reservasi" value="<?= $row['id_reservasi']; ?>">
                                        <input type="hidden" name="aksi" value="checkout">
                                        <button type="submit" class="btn-action btn-checkout" onclick="return confirm('Peringatan: Proses Check-out akan MENGHAPUS data pesanan ini secara permanen. Lanjutkan?');">
                                            <i class="fa-solid fa-door-closed"></i> Check-out
                                        </button>
                                    </form>
                                <?php endif; ?>

                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

        </main>
    </div>

</body>
</html>