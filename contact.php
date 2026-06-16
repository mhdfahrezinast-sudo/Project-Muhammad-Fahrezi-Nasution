<?php
session_start();
// include "koneksi.php"; // Buka comment ini jika halaman contact butuh koneksi database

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
    <title>Kontak Tim Kami - Tubes Project</title>
 
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <link rel="stylesheet" href="css/contact.css">
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-menu">
            <a href="homeuser.php" class="sidebar-item"><i class="fa-solid fa-hotel"></i> Dashboard</a>
            <a href="Room.php" class="sidebar-item"><i class="fa-solid fa-bed"></i> Room</a>
            <a href="contact.php" class="sidebar-item active"><i class="fa-solid fa-envelope"></i> Contact</a>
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
                    <a href="logout.php" class="btn-logout" style="margin-left: 15px; color: red;"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn-signin" style="text-decoration: none; text-align: center;">Sign in / register</a>
                <?php endif; ?>
            </div>
        </nav>


        <div class="bg-pattern-top"></div>
        <div class="bg-pattern-bottom"></div>

        <div class="container"> 
            <header>
                <h1>BERKENALAN DENGAN <span>TIM KAMI</span></h1>
                <p>Kami adalah tim mahasiswa yang berdedikasi untuk membangun solusi inovatif terbaik dalam pemenuhan Tugas Besar ini.</p>
            </header>

            <div class="main-content">

                <main class="team-grid">
                    
                    <div class="team-card">
                        <div class="avatar-container">
                            <img src="asset/home1/logo-profile-yusuf.jpg" alt="Foto Anggota" class="profile-img">
                        </div>
                        <h3>Yusuf Ardiansyah Dwiharjo</h3>
                        <div class="team-role">Backend Developer</div>
                        <p class="team-desc">Sebagai Backend Developer, saya berfokus pada arsitektur sistem dan pengelolaan database untuk memastikan data pengguna tersimpan dengan aman dan aplikasi merespons permintaan dengan cepat.</p>
                        
                        <div class="social-links">
                            <a href="https://www.linkedin.com/in/yusupardiansyahd?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app" target="_blank" class="social-item">
                                <img src="asset/home1/logo-linkedin.webp" alt="LinkedIn" class="social-icon-img">
                                <span class="social-username">@Yusuf Ardiansyah Dwiharjo</span>
                            </a>
                            <a href="https://www.instagram.com/yusupard.i?igsh=OG0yMnQzcHR0Mmpt" target="_blank" class="social-item">
                                <i class="fa-brands fa-instagram social-icon-img" style="color: #E1306C; font-size: 32px;"></i>
                                <span class="social-username">@yusupard.i</span>
                            </a>
                            <a href="https://wa.me/6281234567890" target="_blank" class="social-item">
                                <img src="asset/home1/logo-wa.avif" alt="WhatsApp" class="social-icon-img">
                                <span class="social-username">+62 857-7459-6525</span>
                            </a>
                        </div>
                    </div>

                    <div class="team-card">
                        <div class="avatar-container">
                            <img src="asset/home1/logo-profile-fahrezi.jpeg" alt="Foto Anggota" class="profile-img">
                        </div>
                        <h3>Muhammad Fahrezi Nasution</h3>
                        <div class="team-role">Fullstack Developer</div>
                        <p class="team-desc">Sebagai Fullstack Developer, saya berfokus pada integrasi menyeluruh antara antarmuka pengguna (Frontend) dan logika server (Backend) untuk menciptakan pengalaman aplikasi yang mulus dari ujung ke ujung.</p>
                       
                        <div class="social-links">
                            <a href="https://www.linkedin.com/in/muhammad-fahrezi-nasution-0205a1394" target="_blank" class="social-item">
                                <img src="asset/home1/logo-linkedin.webp" alt="LinkedIn" class="social-icon-img">
                                <span class="social-username">@Muhammad Fahrezi Nasution</span>
                            </a>
                            <a href="https://www.instagram.com/fhrezz_y/" target="_blank" class="social-item">
                                <i class="fa-brands fa-instagram social-icon-img" style="color: #E1306C; font-size: 32px;"></i>
                                <span class="social-username">@fhrezz_y</span>
                            </a>
                            <a href="https://wa.me/6285761464600" target="_blank" class="social-item">
                                <img src="asset/home1/logo-wa.avif" alt="WhatsApp" class="social-icon-img">
                                <span class="social-username">+62 857-6146-4600</span>
                            </a>
                        </div>
                    </div>

                    <div class="team-card">
                        <div class="avatar-container">
                            <img src="asset/home1/logo-profile-fikrii.png" alt="Foto Anggota" class="profile-img">
                        </div>
                        <h3>Fikrii Abdillah Khoiristi</h3>
                        <div class="team-role">Frontend Developer</div>
                        <p class="team-desc">Sebagai Frontend Developer, saya berfokus pada menerjemahkan desain kreatif menjadi kode yang bersih dan interaktif untuk menghadirkan pengalaman pengguna yang modern, fungsional, dan nyaman di setiap perangkat.</p>
                        
                        <div class="social-links">
                            <a href="https://www.linkedin.com/in/fikrii-abdillah-khoiristi-802245390?utm_source=share_via&utm_content=profile&utm_medium=member_android" target="_blank" class="social-item">
                                <img src="asset/home1/logo-linkedin.webp" alt="LinkedIn" class="social-icon-img">
                                <span class="social-username">@Fikrii Abdillah Khoiristi</span>
                            </a>
                            <a href="https://www.instagram.com/abdllh_k.h?igsh=enpxNG9wZHBjanM2" target="_blank" class="social-item">
                                <i class="fa-brands fa-instagram social-icon-img" style="color: #E1306C; font-size: 32px;"></i>
                                <span class="social-username">@fikri_ig</span>
                            </a>
                            <a href="https://wa.me/6281234567890" target="_blank" class="social-item">
                                <img src="asset/home1/logo-wa.avif" alt="WhatsApp" class="social-icon-img">
                                <span class="social-username">+62 877-6142-9436</span>
                            </a>
                        </div>
                    </div>

                </main>
            </div>
        </div>

        <section class="faq-section">
            <h2>FAQ Singkat</h2>
            
            <details class="faq-item">
                <summary>Kebijakan Pembatalan <span class="material-symbols-outlined">expand_more</span></summary>
                <div class="faq-content">
                    Pembatalan gratis dapat dilakukan hingga 48 jam sebelum tanggal kedatangan Anda. Pembatalan setelah batas waktu tersebut akan dikenakan biaya sebesar tarif 1 malam.
                </div>
            </details>
            <details class="faq-item">
                <summary>Waktu Check-in & Check-out <span class="material-symbols-outlined">expand_more</span></summary>
                <div class="faq-content">
                    Waktu standar check-in kami adalah pukul 14:00 WIB, dan check-out pada pukul 12:00 WIB. Permintaan early check-in atau late check-out bergantung pada ketersediaan kamar.
                </div>
            </details>
            <details class="faq-item">
                <summary>Fasilitas Parkir <span class="material-symbols-outlined">expand_more</span></summary>
                <div class="faq-content">
                    Kami menyediakan area parkir gratis yang aman untuk semua tamu hotel, lengkap dengan layanan valet 24 jam tanpa biaya tambahan.
                </div>
            </details>
        </section>

        <footer class="footer">
            <div class="footer-content">
                <div class="footer-logo">Ho-Telyu</div>
                <div class="copyright">
                    © 2026 Ho-Telyu Hotel. All rights reserved.
                </div>
                <div class="footer-links">
                    <a href="#">About Us</a>
                    <a href="customer_support.php">Contact Support</a>
                </div>
            </div>
        </footer>

    </div>

    <script>
        document.querySelector('.hamburger').addEventListener('click', function() {
            document.body.classList.toggle('sidebar-toggled');
        });
    </script>
</body>
</html>