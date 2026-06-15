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
    <link rel="stylesheet" href="css/infinity_pool.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-menu">
            <a href="homeuser.php" class="sidebar-item active"><i class="fa-solid fa-hotel"></i> Dashboard</a>
            <a href="Room.php" class="sidebar-item"><i class="fa-solid fa-bed"></i> Room</a>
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
                <a href="tentang_kami.php">Tentang Kami</a>
                <a href="customer_support.php">Customer support</a>
                
                <?php if ($sudah_login): ?>
                    <span class="user-greeting">Halo, <strong><?= htmlspecialchars($nama_user); ?></strong></span>
                    <a href="logout.php" class="btn-logout" style="margin-left: 15px; color: red;"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn-signin" style="text-decoration: none; text-align: center;">Sign in / register</a>
                <?php endif; ?>
            </div>
        </nav>

        <main class="container">
            <div style="text-align: center; margin-bottom: 30px; padding: 20px; background: #fff; border-radius: 12px; border: 1px solid #e6e8eb;">
                <button id="btn-cek-harga" class="btn-signin" style="background-color: #287dfa; cursor: pointer; color: white; border: none; padding: 10px 20px; border-radius: 5px;">
                    <i class="fa-solid fa-tags"></i> Lihat Pricelist Kamar (Via API)
                </button>
                <div id="hasil-api-harga" style="margin-top: 15px; display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;"></div>
            </div>
            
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

            <footer class="site-footer">
                <div class="footer-container">
                    <div class="footer-top">
                        <div class="footer-column">
                            <h4>Contact us</h4>
                            <ul>
                                <li><a href="#">Customer support</a></li>
                                <li><a href="#">More service info</a></li>
                            </ul>
                            <div class="social-icons">
                                <a href="https://www.facebook.com/" class="social-icon">f</a>
                                <a href="https://x.com/?lang=id" class="social-icon">X</a>
                            </div>
                        </div>

                        <div class="footer-column">
                            <h4>About</h4>
                            <ul>
                                <li><a href="#">About Ho-Telyu.com</a></li>
                                <li><a href="#">News</a></li>
                            </ul>
                        </div>

                        <div class="footer-column">
                            <h4>Other services</h4>
                            <ul>
                                <li><a href="#">Ho-Telyu.com Rewards</a></li>
                                <li><a href="#">Security</a></li>
                            </ul>
                        </div>

                        <div class="footer-column">
                            <h4>Payment methods</h4>
                            <div class="payment-grid">
                                <div class="pay-logo">
                                    <img src="asset/payment/logo-unionpay.png" alt="UnionPay">
                                </div>
                                <div class="pay-logo">
                                    <img src="asset/payment/logo-mastercard.webp" alt="Mastercard">
                                </div>
                                <div class="pay-logo">
                                    <img src="asset/payment/logo-visa.png" alt="Visa">
                                </div>
                                <div class="pay-logo">
                                    <img src="asset/payment/logo-amex.webp" alt="Amex">
                                </div>
                                <div class="pay-logo">
                                    <img src="asset/payment/logo-jcb.png" alt="JCB">
                                </div>
                                <div class="pay-logo">
                                    <img src="asset/payment/logo-dinner.jpg" alt="Diners">
                                </div>
                                <div class="pay-logo">
                                    <img src="asset/payment/logo-discover.png" alt="Discover">
                                </div>
                                <div class="pay-logo">
                                    <img src="asset/payment/logo-gpay.png" alt="G Pay">
                                </div>
                            </div>
                            <h4 class="mt-24">Our partners</h4>
                            <div class="partner-logos">
                                <img src="asset/payment/logo-google.webp" alt="Google" class="partner-img">
                                <img src="asset/payment/logo-tripadvisor.png" alt="Tripadvisor" class="partner-img">
                            </div>
                        </div> </div> <hr class="footer-divider">

                    <div class="footer-bottom">
                        <div class="award-item">
                            <div class="award-icon red">iF</div>
                            <span>iF Design Award 2026</span>
                        </div>
                        <div class="award-item">
                            <div class="award-icon outline">G</div>
                            <span>GOOD DESIGN<br>AWARD 2024</span>
                        </div>
                        <div class="award-item">
                            <div class="award-icon gold">🏆</div>
                            <span>Contact Center<br>of the year 2025</span>
                        </div>
                    </div>
                </div>
            </footer>   
    </div>

    <script>
        document.getElementById('btn-cek-harga').addEventListener('click', function() {
            const tempatHasil = document.getElementById('hasil-api-harga');
            tempatHasil.innerHTML = "<i>Sedang memuat data dari API...</i>";

            fetch('api/api_harga.php')
                .then(response => response.json())
                .then(res => {
                    if(res.status === 'success') {
                        tempatHasil.innerHTML = ""; 
                        res.data.forEach(kamar => {
                            let harga = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(kamar.harga_per_malam);
                            tempatHasil.innerHTML += `
                                <div style="background: white; padding: 15px; border-radius: 8px; border: 1px solid #ddd; width: 200px;">
                                    <h4 style="color: #287dfa;">Tipe ${kamar.nama_tipe}</h4>
                                    <p style="font-weight: bold; margin: 10px 0;">${harga}</p>
                                    <small style="color: #666;">Fasilitas: ${kamar.fasilitas}</small>
                                </div>
                            `;
                        });
                    }
                })
                .catch(error => {
                    console.error('Error API:', error);
                    tempatHasil.innerHTML = "<i>Gagal memuat API</i>";
                });
        });
    </script>
</body>
</html>