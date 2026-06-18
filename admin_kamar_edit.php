<?php
session_start();
include "koneksi.php";
if (!isset($_SESSION['login_admin']) || $_SESSION['login_admin'] !== true) { 
    header("Location: login.php"); 
    exit; 
}
$nama_admin = $_SESSION['nama_admin'] ?? "Administrator"; 

$id_kamar = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$query_kamar = mysqli_query($conn, "SELECT * FROM kamar WHERE id_kamar = '$id_kamar'");
$data_kamar = mysqli_fetch_assoc($query_kamar);

if (!$data_kamar) {
    die("Data kamar tidak ditemukan!");
}

$query_tipe = mysqli_query($conn, "SELECT * FROM tipe_kamar");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kamar - Ho-Telyu Admin</title>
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
                <h2>Edit Kamar: Room <?= htmlspecialchars($data_kamar['nomor_kamar']); ?></h2>
            </div>

            <form id="form-edit-kamar" onsubmit="event.preventDefault(); updateKamar();" class="form-tambah" style="flex-direction: column; align-items: flex-start; max-width: 500px;">
                <input type="hidden" id="edit-id-kamar" value="<?= $data_kamar['id_kamar']; ?>">
                
                <div class="form-group" style="width: 100%;">
                    <label>Nomor Kamar</label>
                    <input type="text" id="edit-nomor" value="<?= htmlspecialchars($data_kamar['nomor_kamar']); ?>" required>
                </div>
                
                <div class="form-group" style="width: 100%;">
                    <label>Tipe Kamar</label>
                    <select id="edit-tipe" required>
                        <?php while($tipe = mysqli_fetch_assoc($query_tipe)): ?>
                            <option value="<?= $tipe['id_tipe']; ?>" <?= ($tipe['id_tipe'] == $data_kamar['id_tipe']) ? 'selected' : ''; ?>>
                                <?= $tipe['nama_tipe']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group" style="width: 100%;">
                    <label>Ganti Gambar Kamar (Opsional)</label>
                    <input type="file" id="edit-gambar" accept="image/*">
                    <small style="color: #718096; margin-top: 5px;">*Biarkan kosong jika tidak ingin mengubah gambar.</small>
                </div>
                
                <button type="submit" class="btn-edit" style="width: 100%; padding: 12px; margin-top: 10px;"><i class="fa-solid fa-save"></i> Simpan Perubahan</button>
            </form>
        </main>
    </div>

    <script src="js/admin_kamar.js"></script>
</body>
</html>