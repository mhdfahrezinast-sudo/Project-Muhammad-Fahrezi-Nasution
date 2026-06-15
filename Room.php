<?php
session_start();

// Mengelola Session di Frontend sesuai diagram
$sudah_login = false;
$nama_user = "";
if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    $sudah_login = true;
    $nama_user = $_SESSION['nama_tamu'] ?? '';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ho-Telyu.com Clone - Your Trip Starts Here</title>
    <link rel="stylesheet" href="css/room.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-menu">
            <a href="homeuser.php" class="sidebar-item"><i class="fa-solid fa-hotel"></i> Dashboard</a>
            <a href="Room.php" class="sidebar-item active"><i class="fa-solid fa-bed"></i> Room</a>
            <a href="contact.php" class="sidebar-item"><i class="fa-solid fa-envelope"></i> Contact</a>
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
                <a href="reservasi.php">Reservation</a>
                <a href="customer_support.php">Customer support</a>
                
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
                </div>
            </section>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <p style="color: #718096; font-size: 14px;">Ketersediaan kamar ditampilkan secara Real-Time.</p>
                <button id="btn-refresh-kamar" style="background: #287dfa; color: white; border: none; padding: 10px 15px; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 13px;">
                    <i class="fa-solid fa-arrows-rotate"></i> Refresh Data
                </button>
            </div>

            <div class="room-category">
                <h2>Single Room</h2>
                <div id="container-single" class="room-container"></div>
            </div>

            <div class="room-category">
                <h2>Double Room</h2>
                <div id="container-double" class="room-container"></div>
            </div>

        </main>
    </div>

    <script>
        window.isLoggedIn = <?php echo $sudah_login ? 'true' : 'false'; ?>;
    </script>
    
    <script src="js/app.js"></script>

</body>
</html>