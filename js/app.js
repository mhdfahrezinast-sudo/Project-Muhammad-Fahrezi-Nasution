/* ==========================================
   FILE: js/app.js
   Pusat Semua Fungsi AJAX Frontend
========================================== */

// 1. FUNGSI LOAD FASILITAS (Untuk homeuser.php)
function loadFasilitas() {
    const containerFasilitas = document.getElementById('container-fasilitas');
    if (!containerFasilitas) return; 

    containerFasilitas.innerHTML = '<p style="text-align: center; width: 100%; color: #718096;"><i class="fa-solid fa-spinner fa-spin"></i> Memuat Fasilitas Hotel...</p>';

    fetch('api/get_fasilitas.php')
        .then(response => response.json())
        .then(res => {
            if(res.status === 'success') {
                containerFasilitas.innerHTML = "";

                res.data.forEach(fas => {
                    let imgPath = fas.gambar.startsWith('http') ? fas.gambar : `asset/home1/${fas.gambar}`;

                    let cardHTML = `
                        <div class="card">
                            <div class="card-img-wrapper">
                                <img src="${imgPath}" alt="${fas.nama_fasilitas}">
                            </div>
                            <div class="card-body">
                                <div class="card-title">
                                    <span class="material-symbols-outlined">${fas.ikon}</span>
                                    <h3>${fas.nama_fasilitas}</h3>
                                </div>
                                <p>${fas.deskripsi}</p>
                            </div>
                        </div>
                    `;
                    containerFasilitas.innerHTML += cardHTML;
                });
            } else {
                containerFasilitas.innerHTML = `<p style="text-align: center; width: 100%; color:red;">${res.pesan}</p>`;
            }
        })
        .catch(error => {
            console.error('AJAX Error:', error);
            containerFasilitas.innerHTML = "<p style='text-align: center; width: 100%; color:red;'>Gagal terhubung ke API Fasilitas.</p>";
        });
}

// 2. FUNGSI LOAD KAMAR (Untuk Room.php)
function loadListKamar() {
    const containerSingle = document.getElementById('container-single');
    const containerDouble = document.getElementById('container-double');

    if (!containerSingle || !containerDouble) return; 

    containerSingle.innerHTML = '<p style="grid-column: 1/-1; text-align: center; color: #718096;"><i class="fa-solid fa-spinner fa-spin"></i> Memuat Single Room...</p>';
    containerDouble.innerHTML = '<p style="grid-column: 1/-1; text-align: center; color: #718096;"><i class="fa-solid fa-spinner fa-spin"></i> Memuat Double Room...</p>';

    fetch('api/get_kamar.php')
        .then(response => response.json())
        .then(res => {
            if(res.status === 'success') {
                containerSingle.innerHTML = "";
                containerDouble.innerHTML = "";

                res.data.forEach(kamar => {
                    let folder = kamar.nama_tipe.toLowerCase().replace(/\s+/g, '');
                    let imgPath = `asset/kamar/${folder}/${kamar.gambar}`;
                    let hargaFormat = new Intl.NumberFormat('id-ID').format(kamar.harga_per_malam);
                    
                    let btnHTML = '';
                    if (kamar.status == 1) { 
                        if (typeof window.isLoggedIn !== 'undefined' && window.isLoggedIn) {
                            btnHTML = `<a href="booking.php?id_kamar=${kamar.id_kamar}" class="btn-card btn-available">Pesan</a>`;
                        } else {
                            btnHTML = `<a href="login.php" class="btn-card btn-login-required">Login untuk Pesan</a>`;
                        }
                    } else { 
                        btnHTML = `<button class="btn-card btn-unavailable" disabled>Tidak Tersedia</button>`;
                    }

                    let cardHTML = `
                        <div class="room-card">
                            <img src="${imgPath}" alt="${kamar.nama_tipe}">
                            <h3>Room ${kamar.nomor_kamar}</h3>
                            <p>Rp ${hargaFormat} / malam</p>
                            ${btnHTML}
                        </div>
                    `;

                    if (kamar.nama_tipe === 'Single') {
                        containerSingle.innerHTML += cardHTML;
                    } else if (kamar.nama_tipe === 'Double') {
                        containerDouble.innerHTML += cardHTML;
                    }
                });

                if(containerSingle.innerHTML === "") containerSingle.innerHTML = "<p style='grid-column: 1/-1;'>Tidak ada kamar Single.</p>";
                if(containerDouble.innerHTML === "") containerDouble.innerHTML = "<p style='grid-column: 1/-1;'>Tidak ada kamar Double.</p>";
            } else {
                containerSingle.innerHTML = `<p style="grid-column: 1/-1; color:red;">${res.pesan}</p>`;
                containerDouble.innerHTML = `<p style="grid-column: 1/-1; color:red;">${res.pesan}</p>`;
            }
        })
        .catch(error => {
            console.error('AJAX Error:', error);
            containerSingle.innerHTML = "<p style='color:red; grid-column: 1/-1;'>Gagal terhubung ke API.</p>";
            containerDouble.innerHTML = "<p style='color:red; grid-column: 1/-1;'>Gagal terhubung ke API.</p>";
        });
}

// 3. FUNGSI CUSTOMER SUPPORT (FAQ & Form Email)
function initCustomerSupport() {
    // A. Toggle FAQ
    const faqButtons = document.querySelectorAll('.faq-toggle');
    if (faqButtons.length > 0) {
        faqButtons.forEach(button => {
            // Gunakan onclick langsung untuk mencegah tumpuk event saat pindah halaman SPA
            button.onclick = () => {
                const faqContent = button.nextElementSibling;
                button.classList.toggle('active');
                if (faqContent.style.display === "block") {
                    faqContent.style.display = "none";
                } else {
                    faqContent.style.display = "block";
                }
            };
        });
    }

    // B. Form AJAX Email
    const formSupport = document.getElementById('form-support');
    const notifPesan = document.getElementById('notif-pesan');
    const btnKirim = document.getElementById('btn-kirim');

    if (formSupport) {
        formSupport.onsubmit = function(e) {
            e.preventDefault(); 

            const nama = document.getElementById('input-nama').value;
            const email = document.getElementById('input-email').value;
            const subjek = document.getElementById('input-subjek').value;
            const pesan = document.getElementById('input-pesan').value;

            btnKirim.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Mengirim...';
            btnKirim.disabled = true;

            const formData = new FormData();
            formData.append('nama', nama);
            formData.append('email', email);
            formData.append('subjek', subjek);
            formData.append('pesan', pesan);

            fetch('api/kirim_email.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(res => {
                notifPesan.style.display = "block";
                if (res.status === 'success') {
                    notifPesan.style.backgroundColor = "#d4edda";
                    notifPesan.style.color = "#155724";
                    notifPesan.innerHTML = res.pesan;
                    formSupport.reset(); 
                } else {
                    notifPesan.style.backgroundColor = "#f8d7da";
                    notifPesan.style.color = "#721c24";
                    notifPesan.innerHTML = res.pesan;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                notifPesan.style.display = "block";
                notifPesan.style.backgroundColor = "#f8d7da";
                notifPesan.style.color = "#721c24";
                notifPesan.innerHTML = "Terjadi kesalahan pada server API.";
            })
            .finally(() => {
                btnKirim.innerHTML = 'Kirim Pesan';
                btnKirim.disabled = false;
            });
        };
    }
}

// 4. FUNGSI INISIALISASI UTAMA (Berjalan saat awal muat & setelah transisi SPA)
window.runAppScripts = function() {
    // Event Hamburger
    const hamburger = document.querySelector('.hamburger');
    if (hamburger && !hamburger.dataset.listenerAttached) {
        hamburger.addEventListener('click', function() {
            document.body.classList.toggle('sidebar-toggled');
        });
        hamburger.dataset.listenerAttached = 'true'; 
    }

    // Jalankan Loaders & Init
    loadFasilitas();
    loadListKamar();
    initCustomerSupport();

    // Event Refresh Tombol Kamar
    const btnRefreshKamar = document.getElementById('btn-refresh-kamar');
    if (btnRefreshKamar && !btnRefreshKamar.dataset.listenerAttached) {
        btnRefreshKamar.addEventListener('click', loadListKamar);
        btnRefreshKamar.dataset.listenerAttached = 'true';
    }
};

// Eksekusi saat pertama kali web dibuka
document.addEventListener("DOMContentLoaded", function() {
    window.runAppScripts();
});