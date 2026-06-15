<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['admin_login']) || $_SESSION['admin_login'] !== true) {
    header("Location: login_admin.php");
    exit;
}
$nama_admin = $_SESSION['nama_admin'] ?? "Administrator"; 

// Mengambil data seluruh kamar beserta nama tipe dan fasilitasnya
$query_kamar = mysqli_query($conn, "
    SELECT k.id_kamar, k.nomor_kamar, k.status, k.gambar, t.nama_tipe, t.harga_per_malam, t.fasilitas 
    FROM kamar k 
    JOIN tipe_kamar t ON k.id_tipe = t.id_tipe 
    ORDER BY k.nomor_kamar ASC
");

// Mengambil data tipe kamar untuk form pilihan tambah kamar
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
    <style>
        .form-tambah { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 24px; border: 1px solid #e2e8f0; display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap;}
        .form-group { display: flex; flex-direction: column; gap: 5px; flex: 1; min-width: 200px;}
        .form-group input, .form-group select, .form-group textarea { padding: 8px 12px; border: 1px solid #cbd5e0; border-radius: 6px; outline: none; }
        .btn-add { background: #3182ce; color: white; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; }
        .btn-add:hover { background: #2b6cb0; }
        .btn-hapus { background: #e53e3e; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; font-weight: bold;}
        .btn-edit { background: #ecc94b; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-size: 13px; font-weight: bold;}
        .btn-edit:hover { background: #d6b231; }
    </style>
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
                <a href="logout.php" class="btn-logout" style="margin-left: 15px; color: red; text-decoration: none;">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            </div>
        </nav>

        <main class="container">
            <div class="admin-header">
                <h2 style="font-size: 24px; color: #222; margin-bottom: 8px;">Manajemen Kamar</h2>
                <p style="color: #4a5568; font-size: 14px; margin-bottom: 24px;">Tambah, ubah fasilitas, status, atau hapus data kamar hotel.</p>
            </div>

            <form action="admin_kamar_proses.php" method="POST" enctype="multipart/form-data" class="form-tambah">
                <input type="hidden" name="aksi" value="tambah">
                <div class="form-group">
                    <label>Nomor Kamar</label>
                    <input type="text" name="nomor_kamar" placeholder="Contoh: 301" required>
                </div>
                <div class="form-group">
                    <label>Tipe Kamar</label>
                    <select name="id_tipe" required>
                        <option value="">-- Pilih Tipe --</option>
                        <?php while($tipe = mysqli_fetch_assoc($query_tipe)): ?>
                            <option value="<?= $tipe['id_tipe']; ?>"><?= $tipe['nama_tipe']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Upload Gambar Kamar</label>
                    <input type="file" name="gambar" accept="image/*" required style="padding: 5px;">
                </div>
                <button type="submit" class="btn-add"><i class="fa-solid fa-plus"></i> Tambah Kamar</button>
            </form>

            <div class="card-table">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>No Kamar</th>
                            <th>Tipe & Harga</th>
                            <th>Fasilitas</th>
                            <th>Status Ketersediaan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($query_kamar)): ?>
                        <tr>
                            <td><strong><?= $row['nomor_kamar']; ?></strong></td>
                            <td><?= $row['nama_tipe']; ?><br><small>Rp <?= number_format($row['harga_per_malam'], 0, ',', '.'); ?></small></td>
                            <td style="max-width: 250px; font-size: 12px;"><?= $row['fasilitas']; ?></td>
                            <td>
                                <?php if($row['status'] == 1): ?>
                                    <span class="badge badge-success">Tersedia</span>
                                <?php else: ?>
                                    <span class="badge badge-warning">Terisi</span>
                                <?php endif; ?>
                            </td>
                            <td style="display: flex; gap: 8px;">
                                <a href="admin_kamar_edit.php?id=<?= $row['id_kamar']; ?>" class="btn-edit"><i class="fa-solid fa-pen"></i> Edit</a>
                                <form action="admin_kamar_proses.php" method="POST" style="margin: 0;">
                                    <input type="hidden" name="id_kamar" value="<?= $row['id_kamar']; ?>">
                                    <input type="hidden" name="aksi" value="hapus">
                                    <button type="submit" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus kamar <?= $row['nomor_kamar']; ?> secara permanen?');">
                                        <i class="fa-solid fa-trash"></i> Hapus
                                    </button>
                                </form>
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