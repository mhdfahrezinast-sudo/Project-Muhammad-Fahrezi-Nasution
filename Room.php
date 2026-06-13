<?php
// 1. Aktifkan session untuk membaca status login di navbar
session_start();
include "koneksi.php";

$sudah_login = false;
$nama_user = "";
if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    $sudah_login = true;
    $nama_user = $_SESSION['nama_tamu'] ?? ''; // Menghindari error jika session kosong
}

// Ambil kamar Single
$querySingle = mysqli_query($conn, "
    SELECT *
    FROM kamar k
    JOIN tipe_kamar t ON k.id_tipe = t.id_tipe
    WHERE t.nama_tipe = 'Single'
");

// Ambil kamar Double
$queryDouble = mysqli_query($conn, "
    SELECT *
    FROM kamar k
    JOIN tipe_kamar t ON k.id_tipe = t.id_tipe
    WHERE t.nama_tipe = 'Double'
");

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ho-Telyu.com Clone - Your Trip Starts Here</title>
    <link rel="stylesheet" href="css/room.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-menu">
            <a href="homeuser.php" class="sidebar-item"><i class="fa-solid fa-hotel"></i> Dashboard</a>
            <a href="Room.php" class="sidebar-item active"><i class="fa-solid fa-bed"></i> Room</a>
            <a href="#" class="sidebar-item"><i class="fa-solid fa-calendar-check"></i> Reservation</a>
            <a href="#" class="sidebar-item"><i class="fa-solid fa-envelope"></i> Contact</a>
        </div>
    </aside>

    <div class="main-wrapper">
        
        <nav class="navbar">
            <div class="nav-left">
                <i class="fa-solid fa-bars hamburger"></i>
                <div class="logo_tel-u img"><img src="asset/home1/LogoTelkom.png" alt="logo_telkom_university"></div>
                <div class="logo">Ho-Telyu<span>.com</span></div>
            </div>
            <div class="nav-right">
                <a href="#">Tentang Kami</a>
                <a href="#">Customer support</a>
                
                <?php if ($sudah_login): ?>
                    <span class="user-greeting">Halo, <strong><?= htmlspecialchars($nama_user); ?></strong></span>
                    <a href="logout.php" class="btn-logout" style="margin-left: 15px; color: red; text-decoration: none;"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn-signin" style="text-decoration: none; text-align: center;">Sign in / register</a>
                <?php endif; ?>
            </div>
        </nav>

        <main class="container">
            
            <section class="hero-section">
                <div class="hero-overlay-text">
                    <h1>Ho-Telyu</h1>
                    <div class="hero-badges">
                        <span><i class="fa-solid fa-circle-check"></i> Secure payment</span>
                        <span><i class="fa-solid fa-circle-check"></i> Support in approx. 30s</span>
                    </div>
                </div>
            </section>

            <div class="room-category">
                <div class="section-header">
                    <h2>Single Room</h2>
                </div>

                <div class="room-container">    
                    <?php while($room = mysqli_fetch_assoc($querySingle)) : ?>
                        <div class="room-card">
                            <img src="asset/kamar/single/<?= $room['gambar']; ?>" alt="<?= $room['nama_tipe']; ?>">
                            
                            <h3>Room <?= $room['nomor_kamar']; ?></h3>
                            <p>Rp <?= number_format($room['harga_per_malam'],0,',','.'); ?> / malam</p>
                            <p>Kapasitas: <?= $room['kapasitas']; ?> Orang</p>

                            <?php if($room['status'] == 1): ?>
                                <?php if ($sudah_login): ?>
                                    <a href="booking.php?id_kamar=<?= $room['id_kamar']; ?>" class="btn-card btn-available">Pesan Kamar</a>
                                <?php else: ?>
                                    <a href="login.php" class="btn-card btn-available">Login untuk Pesan</a>
                                <?php endif; ?>
                            <?php else: ?>
                                <button class="btn-card btn-unavailable" disabled>Tidak Tersedia</button>
                            <?php endif; ?>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>

            <div class="room-category">
                <div class="section-header">
                    <h2>Double Room</h2>
                </div>

                <div class="room-container">
                    <?php while($room = mysqli_fetch_assoc($queryDouble)) : ?>
                        <div class="room-card">
                            <img src="asset/kamar/double/<?= $room['gambar']; ?>" alt="<?= $room['nama_tipe']; ?>">
                            
                            <h3>Room <?= $room['nomor_kamar']; ?></h3>
                            <p>Rp <?= number_format($room['harga_per_malam'],0,',','.'); ?> / malam</p>
                            <p>Kapasitas: <?= $room['kapasitas']; ?> Orang</p>

                            <?php if($room['status'] == 1): ?>
                                <?php if ($sudah_login): ?>
                                    <a href="booking.php?id_kamar=<?= $room['id_kamar']; ?>" class="btn-card btn-available">Pesan Kamar</a>
                                <?php else: ?>
                                    <a href="login.php" class="btn-card btn-available">Login untuk Pesan</a>
                                <?php endif; ?>
                            <?php else: ?>
                                <button class="btn-card btn-unavailable" disabled>Tidak Tersedia</button>
                            <?php endif; ?>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>

        </main>
    </div>

</body>
</html>