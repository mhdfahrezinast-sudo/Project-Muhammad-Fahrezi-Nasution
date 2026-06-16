<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['admin_login']) || $_SESSION['admin_login'] !== true) {
    header("Location: login.php");
    exit;
}
$nama_admin = $_SESSION['nama_admin'] ?? "Administrator"; 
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
                <span class="user-greeting">Halo, <strong><?= htmlspecialchars($nama_admin); ?></strong></span>
                <a href="logout.php" class="btn-logout" style="margin-left: 15px; color: red; text-decoration: none; font-weight: bold;">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            </div>
        </nav>

        <main class="container">
            <div class="admin-header">
                <h2>Riwayat Transaksi</h2>
                <p>Pantau seluruh data transaksi tamu yang telah selesai atau dibatalkan.</p>
            </div>

            <div class="card-table">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Data Tamu</th>
                            <th>Kamar</th>
                            <th>Tanggal Pemesanan</th>
                            <th>Total Pembayaran</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="data-history">
                        <tr><td colspan="6" class="text-center" style="text-align: center; padding: 20px;">Memuat riwayat transaksi...</td></tr>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <script src="js/admin_history.js"></script>

</body>
</html>