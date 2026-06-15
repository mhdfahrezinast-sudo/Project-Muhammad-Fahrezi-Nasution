<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Hubungi Kami - Ho-Telyu Reserve</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    <link rel="stylesheet" href="css/customer_support.css"/>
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
    
    <div class="main-wrapper">
    <main class="container">
        <section class="hero">
            <h1>Ada yang bisa kami bantu?</h1>
            <p>Tim dukungan Ho-Telyu Reserve siap membantu Anda merencanakan masa menginap yang sempurna. Hubungi kami melalui salah satu saluran di bawah ini.</p>
        </section>

        <section class="support-cards">
            <div class="card">
                <div class="icon-wrapper">
                    <span class="material-symbols-outlined">support_agent</span>
                </div>
                <h3>Receptionist</h3>
                <p>Tersedia 24/7 untuk bantuan langsung.</p>
                <div class="highlight-text">+62 800 123 4567</div>
            </div>
            
            <div class="card">
                <div class="icon-wrapper">
                    <span class="material-symbols-outlined">mail</span>
                </div>
                <h3>Email</h3>
                <p>Kami membalas dalam waktu 24 jam.</p>
                <div class="highlight-text">support@Ho-Telyureserve.com</div>
            </div>

            <div class="card">
                <div class="icon-wrapper">
                    <span class="material-symbols-outlined">chat</span>
                </div>
                <h3>Live Chat</h3>
                <p>Ngobrol langsung dengan agen kami.</p>
                <button class="btn-outline">Mulai Chat</button>
            </div>
        </section>

        <div class="bottom-section">
            <section class="contact-form card">
                <h2>Kirim Pesan</h2>
                <form>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" placeholder="Masukkan nama Anda"/>
                        </div>
                        <div class="form-group">
                            <label>Alamat Email</label>
                            <input type="email" placeholder="nama@email.com"/>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Subjek</label>
                        <select>
                            <option>Pertanyaan Reservasi</option>
                            <option>Fasilitas Hotel</option>
                            <option>Umpan Balik</option>
                            <option>Lainnya</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Pesan</label>
                        <textarea placeholder="Tulis pesan Anda di sini..." rows="4"></textarea>
                    </div>
                    <button type="button" class="btn-primary w-full">Kirim Pesan</button>
                </form>
            </section>

            <section class="faq-section card">
                 <h2>Pertanyaan Umum</h2>
                 <div class="faq-list">
                     <div class="faq-item">
                         <button class="faq-toggle">
                             <span>Apakah tersedia Wi-Fi gratis?</span>
                             <span class="material-symbols-outlined">expand_more</span>
                         </button>
                         <div class="faq-content">Ya, Wi-Fi berkecepatan tinggi tersedia gratis di seluruh area resor, termasuk kamar dan area umum.</div>
                     </div>
                     <div class="faq-item">
                         <button class="faq-toggle">
                             <span>Jam berapa waktu check-in dan check-out?</span>
                             <span class="material-symbols-outlined">expand_more</span>
                         </button>
                         <div class="faq-content">Waktu check-in standar kami adalah pukul 15:00, dan check-out pada pukul 12:00 siang.</div>
                     </div>
                     <div class="faq-item">
                         <button class="faq-toggle">
                             <span>Apakah ada fasilitas gym?</span>
                             <span class="material-symbols-outlined">expand_more</span>
                         </button>
                         <div class="faq-content">Tentu, pusat kebugaran kami buka 24 jam untuk semua tamu menginap.</div>
                     </div>
                     <div class="faq-item">
                         <button class="faq-toggle">
                             <span>Bagaimana kebijakan pembatalan?</span>
                             <span class="material-symbols-outlined">expand_more</span>
                         </button>
                         <div class="faq-content">Kebijakan pembatalan bervariasi berdasarkan jenis harga yang dipesan. Silakan merujuk pada konfirmasi pemesanan Anda.</div>
                     </div>
                 </div>
            </section>

            <script>
                document.querySelectorAll('.faq-toggle').forEach(button => {
                    button.addEventListener('click', () => {
                        const faqContent = button.nextElementSibling;

                        // Toggle Class untuk rotasi ikon
                        button.classList.toggle('active');

                        // Toggle Tampilan Konten
                        if (faqContent.style.display === "block") {
                            faqContent.style.display = "none";
                        } else {
                            faqContent.style.display = "block";
                        }
                    });
                });
            </script>
        </div>
    </main>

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

    <script src="script.js"></script>
</body>
</html>