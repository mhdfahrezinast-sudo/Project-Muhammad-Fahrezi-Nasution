<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['admin_login']) || $_SESSION['admin_login'] !== true) {
    header("Location: login.php");
    exit;
}
$nama_admin = $_SESSION['nama_admin'] ?? "Administrator"; 
$query_tipe = mysqli_query($conn, "SELECT * FROM tipe_kamar");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kamar - Ho-Telyu Admin</title>
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-menu">
            <a href="dashboard_admin.php" class="sidebar-item"><i class="fa-solid fa-chart-line"></i> Dashboard Admin</a>
            <a href="admin_kamar.php" class="sidebar-item active"><i class="fa-solid fa-bed"></i> Kelola Kamar</a>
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
                <a href="logout.php" class="btn-logout">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            </div>
        </nav>

        <main class="container">
            <div class="admin-header">
                <h2>Manajemen Kamar</h2>
                <p>Tambah dan kelola data kamar hotel.</p>
            </div>

            <form id="form-tambah-kamar" onsubmit="event.preventDefault(); tambahKamar();" class="form-tambah">
                <div class="form-group">
                    <label>Nomor Kamar</label>
                    <input type="text" id="input-nomor" placeholder="Contoh: 301" required>
                </div>
                <div class="form-group">
                    <label>Tipe Kamar</label>
                    <select id="input-tipe" required>
                        <option value="">-- Pilih Tipe --</option>
                        <?php while($tipe = mysqli_fetch_assoc($query_tipe)): ?>
                            <option value="<?= $tipe['id_tipe']; ?>"><?= $tipe['nama_tipe']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Gambar Kamar</label>
                    <input type="file" id="input-gambar" accept="image/*" required>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn-add"><i class="fa-solid fa-plus"></i> Tambah Kamar</button>
                </div>
            </form>

            <div class="card-table">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>No Kamar</th>
                            <th>Tipe & Harga</th>
                            <th>Fasilitas</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="data-kamar">
                        <tr><td colspan="5" class="text-center">Memuat data...</td></tr>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <script src="js/admin_kamar.js"></script>
</body>
</html>