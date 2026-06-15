<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['admin_login']) || $_SESSION['admin_login'] !== true) {
    header("Location: login_admin.php");
    exit;
}
$nama_admin = $_SESSION['nama_admin'] ?? "Administrator"; 

// Ambil data kamar spesifik
$id_kamar = mysqli_real_escape_string($conn, $_GET['id']);
$query = mysqli_query($conn, "SELECT k.*, t.fasilitas, t.id_tipe FROM kamar k JOIN tipe_kamar t ON k.id_tipe = t.id_tipe WHERE k.id_kamar = '$id_kamar'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location.href='admin_kamar.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kamar - Ho-Telyu Admin</title>
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .form-tambah { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 24px; border: 1px solid #e2e8f0; display: flex; flex-direction: column; gap: 15px; max-width: 600px;}
        .form-group { display: flex; flex-direction: column; gap: 5px; }
        .form-group input, .form-group textarea { padding: 10px 12px; border: 1px solid #cbd5e0; border-radius: 6px; outline: none; }
        .form-group textarea { height: 100px; resize: vertical; }
        .btn-add { background: #3182ce; color: white; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; width: fit-content;}
        .btn-add:hover { background: #2b6cb0; }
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
                <h2 style="font-size: 24px; color: #222; margin-bottom: 8px;">Edit Data Kamar</h2>
                <p style="color: #4a5568; font-size: 14px; margin-bottom: 24px;">Kembali ke <a href="admin_kamar.php" style="color: #3182ce;">Daftar Kamar</a></p>
            </div>

            <form action="admin_kamar_proses.php" method="POST" enctype="multipart/form-data" class="form-tambah">
                <input type="hidden" name="aksi" value="edit">
                <input type="hidden" name="id_kamar" value="<?= $data['id_kamar']; ?>">
                <input type="hidden" name="id_tipe" value="<?= $data['id_tipe']; ?>">
                
                <div class="form-group">
                    <label>Nomor Kamar</label>
                    <input type="text" name="nomor_kamar" value="<?= $data['nomor_kamar']; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Fasilitas <small style="color: #e53e3e;">(Perubahan ini berlaku untuk semua kamar bertipe sama)</small></label>
                    <textarea name="fasilitas" required><?= $data['fasilitas']; ?></textarea>
                </div>

                <div class="form-group">
                    <label>Ganti Gambar <small>(Biarkan kosong jika tidak ingin mengubah foto)</small></label>
                    <input type="file" name="gambar" accept="image/*" style="padding: 5px;">
                    <?php if($data['gambar']): ?>
                        <small style="color: #718096; margin-top: 5px;">File saat ini: <?= $data['gambar']; ?></small>
                    <?php endif; ?>
                </div>
                
                <button type="submit" class="btn-add"><i class="fa-solid fa-save"></i> Simpan Perubahan</button>
            </form>
        </main>
    </div>
</body>
</html>