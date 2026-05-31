<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ho-Telyu.com Clone - Your Trip Starts Here</title>
    <!-- Menghubungkan ke file CSS terpisah -->
    <link rel="stylesheet" href="css/room.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

    <!-- SIDEBAR KIRI -->
    <aside class="sidebar">
        <div class="sidebar-menu">
            <a href="homeuser.html" class="sidebar-item "><i class="fa-solid fa-hotel"></i> Dashboard</a>
            <a href="Room.php" class="sidebar-item active"><i class="fa-solid fa-plane"></i> Room</a>
            <a href="#" class="sidebar-item"><i class="fa-solid fa-train"></i> Reservation</a>
            <a href="#" class="sidebar-item"><i class="fa-solid fa-train"></i> Promo</a>
            <a href="#" class="sidebar-item"><i class="fa-solid fa-ticket"></i>Contact</a>
            
        </div>
    </aside>

    <!-- KONTEN UTAMA SISI KANAN -->
    <div class="main-wrapper">
        
        <!-- NAVBAR ATAS -->
        <nav class="navbar">
            <div class="nav-left">
                <i class="fa-solid fa-bars hamburger"></i>
                <div class="logo_tel-u img"> <img src="asset/home1/LogoTelkom.png       " alt="logo_telkom_university"></div>
                <div class="logo">Ho-Telyu<span>.com</span></div>
                <div class="search-nav">
                    <input type="text" placeholder="Search">
                    <button><i class="fa-solid fa-magnifying-glass"></i></button>
                </div>
            </div>
            <div class="nav-right">
                <a href="#">Tentang Kami</a>
                <a href="#">Customer support</a>
                <button class="btn-signin">Sign in / register</button>
            </div>
        </nav>

        <!-- CONTAINER UTAMA -->
        <main class="container">
            
            <!-- HERO HERO BANNER SECTION -->
            <section class="hero-section">
                <div class="hero-overlay-text">
                    <h1>Ho-Telyu</h1>
                    <div class="hero-badges">
                        <span><i class="fa-solid fa-circle-check"></i> Secure payment</span>
                        <span><i class="fa-solid fa-circle-check"></i> Support in approx. 30s</span>
                    </div>
                </div>

                <!-- FORM PENCARIAN MENEMPEL HERO -->
                <div class="search-wrapper">
                    <!-- Form Input Utama -->
                    <div class="search-box">
                        <div class="input-block flex-2">
                            <label>Room Type</label>
                            <input type="text" placeholder="Standard/Deluxe/Suite" value="">
                        </div>
                        <div class="input-block">
                            <label>Check-in</label>
                            <div class="date-text"><input type="date"></div>
                
                        </div>
                        <div class="input-block">
                            <label>Check-out</label>
                            <div class="date-text"><input type="date"></div>
                        </div>
                        <button class="search-trigger-btn"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
                    </div>
                </div>
            </section>

            <section class="room-section">

                <!-- SINGLE ROOM -->
                <div class="room-category">

                    <div class="section-header">
                        <h2>Single Room</h2>
                        <a href="single_room.php" class="see-all-btn">
                            Lihat Semua →
                        </a>
                    </div>
                    
                    <div class="room-container">
                        <?php
                        $singleRooms = glob("asset/kamar/single/*.jpg");
                        $singleRooms = array_slice($singleRooms, 0, 3);

                        foreach($singleRooms as $index => $room){
                        ?>
                            <div class="room-card">
                                <img src="<?= $room ?>" alt="Single Room">
                                <h3>Single Room <?= $index + 1 ?></h3>
                            </div>
                        <?php } ?>
                    </div>
                </div>

                <!-- DOUBLE ROOM -->
                <div class="room-category">

                    <div class="section-header">
                        <h2>Double Room</h2>
                        <a href="double_room.php" class="see-all-btn">
                            Lihat Semua →
                        </a>
                    </div>

                    <div class="room-container">
                        <?php
                        $doubleRooms = glob("asset/kamar/double/*.jpg");
                        $doubleRooms = array_slice($doubleRooms, 0, 3);

                        foreach($doubleRooms as $index => $room){
                        ?>
                            <div class="room-card">
                                <img src="<?= $room ?>" alt="Double Room">
                                <h3>Double Room <?= $index + 1 ?></h3>
                            </div>
                        <?php } ?>
                    </div>

                </div>

            </section>
        </main>
    </div>

</body>
</html>
