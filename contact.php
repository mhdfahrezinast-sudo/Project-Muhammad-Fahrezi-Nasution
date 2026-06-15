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
    <link rel="stylesheet" href="css/contact.css">
    
</head>
<body>

        <nav class="navbar">
            <div class="nav-left">
                <i class="fa-solid fa-bars hamburger"></i>
                <div class="logo_tel-u img"><img src="asset/home1/LogoTelkom.png" alt="logo_telkom_university"></div>
                <div class="logo">Ho-Telyu<span>.com</span></div>
            </div>
            <div class="nav-right">
                <a href="homeuser.php">Dashboard</a>
                <a href="Room.php">Room</a>
                <a href="login.php" class="btn-signin" style="text-decoration: none; text-align: center;">Sign in / register</a>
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

            <aside class="contact-sidebar">
                <h2>Hubungi Kami</h2>
                <form action="#" method="POST">
                    <div class="form-group">
                        <label for="name">Nama Lengkap</label>
                        <input type="text" id="name" name="name" placeholder="Masukkan nama Anda" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" placeholder="nama@email.com" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Pesan</label>
                        <textarea id="message" name="message" rows="4" placeholder="Tuliskan pesan Anda di sini..." required></textarea>
                    </div>
                    <button type="submit" class="btn-submit">KIRIM PESAN</button>
                </form>

                <div class="additional-info">
                    <div class="info-item">
                        <span class="info-label">Lokasi Hotel:</span>
                        <span class="info-value">Buah Batu, Bandung, Indonesia</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Waktu Respons:</span>
                        <span class="info-value">Senin - Jumat (09.00 - 17.00 WIB)</span>
                    </div>
                </div>
            </aside>

            <main class="team-grid">
                
                <!-- Anggota 1 -->
                <div class="team-card">
                    <div class="avatar-container">
                        <img src="asset/home1/logo-profile-yusuf.jpg" alt="Foto Anggota" class="profile-img">
                    </div>
                    <h3>Yusuf Ardiansyah Dwiharjo</h3>
                    <div class="team-role">Backend Developer</div>
                    <p class="team-desc">Sebagai Backend Developer, saya berfokus pada arsitektur sistem dan pengelolaan database untuk memastikan data pengguna tersimpan dengan aman dan aplikasi merespons permintaan dengan cepat.</p>
                    
                    <div class="social-links">
                        <a href="https://linkedin.com" target="_blank">
                            <img src="asset/home1/logo-linkedin.webp" alt="LinkedIn" class="social-icon-img">
                        </a>
                        <a href="https://whatsapp.com" target="_blank">
                            <img src="asset/home1/logo-wa.avif" alt="WhatsApp" class="social-icon-img">
                        </a>
                        <a href="mailto:fathur@email.com">
                            <img src="asset/home1/logo-email.webp" alt="Email" class="social-icon-img">
                        </a>
                    </div>
                </div>

                <!-- Anggota 2 -->
                <div class="team-card">
                    <div class="avatar-container">
                        <img src="asset/home1/logo-profile-fahrezi.jpeg" alt="Foto Anggota" class="profile-img">
                    </div>
                    <h3>Muhammad Fahrezi Nasution</h3>
                    <div class="team-role">Fullstack Developer</div>
                    <p class="team-desc">Sebagai Fullstack Developer, saya berfokus pada integrasi menyeluruh antara antarmuka pengguna (Frontend) dan logika server (Backend) untuk menciptakan pengalaman aplikasi yang mulus dari ujung ke ujung.</p>
                   
                    <div class="social-links">
                        <a href="https://linkedin.com" target="_blank">
                            <img src="asset/home1/logo-linkedin.webp" alt="LinkedIn" class="social-icon-img">
                        </a>
                        <a href="https://whatsapp.com" target="_blank">
                            <img src="asset/home1/logo-wa.avif" alt="WhatsApp" class="social-icon-img">
                        </a>
                        <a href="mailto:fathur@email.com">
                            <img src="asset/home1/logo-email.webp" alt="Email" class="social-icon-img">
                        </a>
                    </div>
                </div>

                <!-- Anggota 3 -->
                <div class="team-card">
                    <div class="avatar-container">
                        <img src="asset/home1/logo-profile-fikrii.png" alt="Foto Anggota" class="profile-img">
                    </div>
                    <h3>Fikrii Abdillah Khoiristi</h3>
                    <div class="team-role">Frontend Developer</div>
                    <p class="team-desc">Sebagai Frontend Developer, saya berfokus pada menerjemahkan desain kreatif menjadi kode yang bersih dan interaktif untuk menghadirkan pengalaman pengguna yang modern, fungsional, dan nyaman di setiap perangkat.</p>
                    
                    <div class="social-links">
                        <a href="https://linkedin.com" target="_blank">
                            <img src="asset/home1/logo-linkedin.webp" alt="LinkedIn" class="social-icon-img">
                        </a>
                        <a href="https://whatsapp.com" target="_blank">
                            <img src="asset/home1/logo-wa.avif" alt="WhatsApp" class="social-icon-img">
                        </a>
                        <a href="mailto:fathur@email.com">
                            <img src="asset/home1/logo-email.webp" alt="Email" class="social-icon-img">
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
            <div class="footer-links">
                <a href="#">About Us</a>
                <a href="#">Terms of Service</a>
                <a href="#">Privacy Policy</a>
                <a href="#">Contact Support</a>
            </div>
            <div class="copyright">
                © 2026 Ho-Telyu Hotel. All rights reserved.
            </div>
        </div>
    </footer>

</body>
</html>
