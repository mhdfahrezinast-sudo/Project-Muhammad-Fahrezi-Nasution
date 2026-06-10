<?php
session_start();

$sudah_login = false;
if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    $sudah_login = true;
    $nama_user = $_SESSION['nama_tamu'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ho-Telyu.com Clone - Your Trip Starts Here</title>
    <link rel="stylesheet" href="css/home1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-menu">
            <a href="homeuser.php" class="sidebar-item active"><i class="fa-solid fa-hotel"></i> Dashboard</a>
            <a href="Room.php" class="sidebar-item"><i class="fa-solid fa-bed"></i> Room</a>
            <a href="reservation.php" class="sidebar-item"><i class="fa-solid fa-calendar-check"></i> Reservation</a>
            <a href="#" class="sidebar-item"><i class="fa-solid fa-envelope"></i> Contact</a>
        </div>
    </aside>

    <div class="main-wrapper">
        
        <nav class="navbar">
            <div class="nav-left">
                <i class="fa-solid fa-bars hamburger"></i>
                <div class="logo_tel-u img"> <img src="asset/home1/LogoTelkom.png" alt="logo_telkom_university"></div>
                <div class="logo">Ho-Telyu<span>.com</span></div>
            </div>
            <div class="nav-right">
                <a href="#">Tentang Kami</a>
                <a href="#">Customer support</a>
                
                <?php if ($sudah_login): ?>
                    <span class="user-greeting">Halo, <strong><?= $nama_user; ?></strong></span>
                    <a href="logout.php" class="btn-logout" style="margin-left: 15px; color: red;"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn-signin" style="text-decoration: none; text-align: center; display: inline-block; line-height: normal;">Sign in / register</a>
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

        </main>
    </div>

</body>
</html>