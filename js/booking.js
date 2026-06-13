document.addEventListener('DOMContentLoaded', () => {
    // Ambil elemen DOM
    const checkinInput = document.getElementById('checkin');
    const checkoutInput = document.getElementById('checkout');
    const displayDurasi = document.getElementById('displayDurasi');
    const displayTotal = document.getElementById('displayTotal');
    const btnKonfirmasi = document.getElementById('btnKonfirmasi');
    const containerUtama = document.getElementById('bookingData');
    
    // Ambil data harga dan status dari atribut HTML (data-*)
    const hargaPerMalam = parseInt(containerUtama.dataset.harga); 
    const statusKamar = parseInt(containerUtama.dataset.status);

    // Fungsi Format Rupiah
    const formatRupiah = (angka) => {
        return new Intl.NumberFormat('id-ID', { 
            style: 'currency', 
            currency: 'IDR', 
            minimumFractionDigits: 0 
        }).format(angka);
    };

    // Mencegah pemilihan tanggal sebelum hari ini (Set Waktu Lokal WIB)
    const today = new Date();
    today.setMinutes(today.getMinutes() - today.getTimezoneOffset());
    const todayString = today.toISOString().split('T')[0];
    checkinInput.setAttribute('min', todayString);

    // Fungsi Kalkulasi Harga
    function updateKalkulasi() {
        if (checkinInput.value && checkoutInput.value) {
            const checkinDate = new Date(checkinInput.value);
            const checkoutDate = new Date(checkoutInput.value);
            
            // Validasi: Checkout harus minimal 1 hari setelah Checkin
            if (checkoutDate <= checkinDate) {
                alert("Tanggal Check-Out harus minimal 1 hari setelah Tanggal Check-In!");
                checkoutInput.value = "";
                resetKalkulasi();
                return;
            }

            // Menghitung selisih hari
            const timeDiff = checkoutDate.getTime() - checkinDate.getTime();
            const diffDays = Math.ceil(timeDiff / (1000 * 3600 * 24));
            
            // Kalkulasi Total
            const totalHarga = diffDays * hargaPerMalam;

            // Update UI
            displayDurasi.textContent = `${diffDays} Malam`;
            displayTotal.textContent = formatRupiah(totalHarga);
            
            // Jika kamar tersedia, aktifkan tombol
            if (statusKamar === 1 && btnKonfirmasi) {
                btnKonfirmasi.disabled = false; 
            }
        } else {
            resetKalkulasi();
        }
    }

    // Fungsi Reset UI
    function resetKalkulasi() {
        displayDurasi.textContent = "0 Malam";
        displayTotal.textContent = "Rp 0";
        if(btnKonfirmasi) btnKonfirmasi.disabled = true;
    }

    // Event Listener: Ketika tanggal check-in dipilih
    checkinInput.addEventListener('change', () => {
        if(checkinInput.value) {
            const minCheckout = new Date(checkinInput.value);
            minCheckout.setDate(minCheckout.getDate() + 1);
            // Set min value untuk kalender checkout
            checkoutInput.setAttribute('min', minCheckout.toISOString().split('T')[0]);
        }
        updateKalkulasi();
    });

    // Event Listener: Ketika tanggal check-out dipilih
    checkoutInput.addEventListener('change', updateKalkulasi);
});