<?php
session_start();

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
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Hubungi Kami - Ho-Telyu Reserve</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <link rel="stylesheet" href="css/customer_support.css"/>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-menu">
            <a href="homeuser.php" class="sidebar-item"><i class="fa-solid fa-hotel"></i> Dashboard</a>
            <a href="Room.php" class="sidebar-item "><i class="fa-solid fa-bed"></i> Room</a>
            <a href="contact.php" class="sidebar-item"><i class="fa-solid fa-envelope"></i> Contact</a>
            
            <a href="customer_support.php" class="sidebar-item active"><i class="fa-solid fa-headset"></i> Customer Support</a>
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
                
                <?php if ($sudah_login): ?>
                    <span class="user-greeting">Halo, <strong><?= htmlspecialchars($nama_user); ?></strong></span>
                    <a href="logout.php" class="btn-logout" style="margin-left: 15px; color: red; text-decoration: none;"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn-signin" style="text-decoration: none; text-align: center;">Sign in / register</a>
                <?php endif; ?>
            </div>
        </nav>
        
        <main class="container">
            <section class="hero">
                <h1>Ada yang bisa kami bantu?</h1>
                <p>Tim dukungan Ho-Telyu Reserve siap membantu Anda merencanakan masa menginap yang sempurna.</p>
            </section>

            <section class="support-cards">
                <div class="card">
                    <div class="icon-wrapper"><span class="material-symbols-outlined">support_agent</span></div>
                    <h3>Receptionist</h3>
                    <p>Tersedia 24/7 untuk bantuan langsung.</p>
                    <div class="highlight-text">+62 857 6146 4600</div>
                </div>
                
                <div class="card">
                    <div class="icon-wrapper"><span class="material-symbols-outlined">mail</span></div>
                    <h3>Email</h3>
                    <p>Kami membalas dalam waktu 24 jam.</p>
                    <div class="highlight-text">mhd.fahrezinast@gmail.com</div>
                </div>
            </section>

            <div class="bottom-section">
                <section class="contact-form card">
                    <h2>Kirim Pesan</h2>
                    
                    <div id="notif-pesan" style="display: none; margin-bottom: 15px;"></div>

                    <form id="form-support" onsubmit="event.preventDefault(); kirimPesanSupport();">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Nama Lengkap</label>
                                <input type="text" id="input-nama" placeholder="Masukkan nama Anda" required/>
                            </div>
                            <div class="form-group">
                                <label>Alamat Email</label>
                                <input type="email" id="input-email" placeholder="nama@email.com" required/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Subjek</label>
                            <select id="input-subjek">
                                <option value="Pertanyaan Reservasi">Pertanyaan Reservasi</option>
                                <option value="Fasilitas Hotel">Fasilitas Hotel</option>
                                <option value="Umpan Balik">Umpan Balik</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Pesan</label>
                            <textarea id="input-pesan" placeholder="Tulis pesan Anda di sini..." rows="4" required></textarea>
                        </div>
                        <button type="submit" class="btn-primary">Kirim Pesan</button>
                    </form>
                </section>

                <section class="faq-section card">
                     <h2>Pertanyaan Umum</h2>
                     <div class="faq-list">
                         <div class="faq-item">
                             <button class="faq-toggle" type="button">
                                 <span>Apakah tersedia Wi-Fi gratis?</span>
                                 <span class="material-symbols-outlined">expand_more</span>
                             </button>
                             <div class="faq-content">Ya, Wi-Fi berkecepatan tinggi tersedia gratis di seluruh area resor.</div>
                         </div>
                         <div class="faq-item">
                             <button class="faq-toggle" type="button">
                                 <span>Jam berapa waktu check-in dan check-out?</span>
                                 <span class="material-symbols-outlined">expand_more</span>
                             </button>
                             <div class="faq-content">Waktu check-in standar adalah pukul 15:00, dan check-out pada 12:00.</div>
                         </div>
                     </div>
                </section>
            </div>
        </main>
    </div>

    <script src="js/app.js"></script>
</body>
</html>