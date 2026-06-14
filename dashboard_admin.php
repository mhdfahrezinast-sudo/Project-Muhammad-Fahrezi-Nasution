<?php
session_start();
include "koneksi.php";

// Cek Keamanan Session Admin
if (!isset($_SESSION['admin_login']) || $_SESSION['admin_login'] !== true) {
    header("Location: login_admin.php");
    exit;
}

$sudah_login_admin = true; 
$nama_admin = $_SESSION['nama_admin'] ?? "Administrator"; 

// --- MENGAMBIL DATA STATISTIK UNTUK DASHBOARD ---
// 1. Total Kamar
$q_kamar = mysqli_query($conn, "SELECT COUNT(id_kamar) as total FROM kamar");
$tot_kamar = mysqli_fetch_assoc($q_kamar)['total'];

// 2. Reservasi Aktif (Belum Selesai)
$q_reservasi = mysqli_query($conn, "SELECT COUNT(id_reservasi) as total FROM reservasi WHERE status_reservasi != 'Selesai'");
$tot_reservasi = mysqli_fetch_assoc($q_reservasi)['total'];

// 3. Total Pendapatan (Hanya yang sudah Lunas)
$q_pendapatan = mysqli_query($conn, "SELECT SUM(total_bayar) as total FROM reservasi WHERE status_pembayaran = 'Lunas'");
$tot_pendapatan = mysqli_fetch_assoc($q_pendapatan)['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Ho-Telyu</title>
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        /* Tambahan CSS Khusus Widget Dashboard */
        .dashboard-widgets { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .widget-card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); display: flex; align-items: center; gap: 20px; border: 1px solid #e2e8f0; }
        .widget-icon { width: 60px; height: 60px; border-radius: 50%; display: flex; justify-content: center; align-items: center; font-size: 24px; }
        .icon-blue { background: #ebf8ff; color: #3182ce; }
        .icon-green { background: #e6fffa; color: #319795; }
        .icon-orange { background: #fffaf0; color: #dd6b20; }
        .widget-info h3 { font-size: 14px; color: #718096; margin-bottom: 5px; }
        .widget-info p { font-size: 24px; font-weight: bold; color: #2d3748; }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-menu">
            <a href="dashboard_admin.php" class="sidebar-item active"><i class="fa-solid fa-chart-line"></i> Dashboard Admin</a>
            <a href="admin_kamar.php" class="sidebar-item"><i class="fa-solid fa-bed"></i> Kelola Kamar</a>
            <a href="admin_reservasi.php" class="sidebar-item"><i class="fa-solid fa-bell-concierge"></i> Data Reservasi</a>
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
                <span class="user-greeting">Halo, <strong><?= htmlspecialchars($nama_admin); ?></strong></span>
                <a href="logout.php" class="btn-logout" style="margin-left: 15px; color: red; text-decoration: none;">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            </div>
        </nav>

        <main class="container">
            <div class="admin-header">
                <h2 style="font-size: 24px; color: #222; margin-bottom: 8px;">Dashboard Ikhtisar</h2>
                <p style="color: #4a5568; font-size: 14px; margin-bottom: 24px;">Selamat datang kembali, berikut adalah ringkasan sistem hotel Anda.</p>
            </div>

            <div class="dashboard-widgets">
                <div class="widget-card">
                    <div class="widget-icon icon-blue"><i class="fa-solid fa-door-open"></i></div>
                    <div class="widget-info">
                        <h3>Total Kamar</h3>
                        <p><?= $tot_kamar; ?> Kamar</p>
                    </div>
                </div>
                <div class="widget-card">
                    <div class="widget-icon icon-orange"><i class="fa-solid fa-clipboard-list"></i></div>
                    <div class="widget-info">
                        <h3>Reservasi Aktif</h3>
                        <p><?= $tot_reservasi; ?> Pesanan</p>
                    </div>
                </div>
                <div class="widget-card">
                    <div class="widget-icon icon-green"><i class="fa-solid fa-money-bills"></i></div>
                    <div class="widget-info">
                        <h3>Total Pendapatan</h3>
                        <p>Rp <?= number_format($tot_pendapatan, 0, ',', '.'); ?></p>
                    </div>
                </div>
            </div>

        </main>
    </div>
</body>
</html>