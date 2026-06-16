
document.addEventListener("DOMContentLoaded", function () {
    var checkinInput = document.getElementById("checkin");
    var checkoutInput = document.getElementById("checkout");
    var displayDurasi = document.getElementById("displayDurasi");
    var displayTotal = document.getElementById("displayTotal");
    var btnKonfirmasi = document.getElementById("btnKonfirmasi");

    var bookingData = document.getElementById("bookingData");
    if (!bookingData) return;

    var hargaPerMalam = parseInt(bookingData.getAttribute("data-harga"));
    var statusKamar = parseInt(bookingData.getAttribute("data-status"));

    var today = new Date().toISOString().split('T')[0];
    checkinInput.setAttribute('min', today);

    function hitungTotal() {
        var valIn = checkinInput.value;
        var valOut = checkoutInput.value;

        if (valIn && valOut) {
            var dateIn = new Date(valIn);
            var dateOut = new Date(valOut);

            var selisihWaktu = dateOut.getTime() - dateIn.getTime();
            var selisihHari = Math.ceil(selisihWaktu / (1000 * 3600 * 24));

            if (selisihHari > 0) {
                displayDurasi.textContent = selisihHari + " Malam";
                
                var total = selisihHari * hargaPerMalam;
                displayTotal.textContent = "Rp " + total.toLocaleString('id-ID');

                if (statusKamar === 1) {
                    btnKonfirmasi.disabled = false;
                }
            } else {
                displayDurasi.textContent = "0 Malam";
                displayTotal.textContent = "Rp 0";
                btnKonfirmasi.disabled = true;
            }
        } else {
            displayDurasi.textContent = "0 Malam";
            displayTotal.textContent = "Rp 0";
            btnKonfirmasi.disabled = true;
        }
    }

    checkinInput.addEventListener("change", function() {
        if(checkinInput.value) {
            var minOutDate = new Date(checkinInput.value);
            minOutDate.setDate(minOutDate.getDate() + 1);
            checkoutInput.setAttribute('min', minOutDate.toISOString().split('T')[0]);
        }
        hitungTotal();
    });
    
    checkoutInput.addEventListener("change", hitungTotal);
});


function prosesBookingAJAX() {
    var form = document.getElementById("bookingForm");
    var btnKonfirmasi = document.getElementById("btnKonfirmasi");

    var checkin = document.getElementById("checkin").value;
    var checkout = document.getElementById("checkout").value;
    if (!checkin || !checkout) {
        alert("Mohon lengkapi tanggal Check-In dan Check-Out!");
        return;
    }

    btnKonfirmasi.disabled = true;
    btnKonfirmasi.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Memproses...';

    var formData = new FormData(form);
    var apiUrl = "api/user_booking.php";

    var xhr = new XMLHttpRequest();
    xhr.open("POST", apiUrl, true);
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            var respon = xhr.responseText.trim();

            if (respon === "SUKSES") {
                alert("Pemesanan berhasil! Silakan lakukan pembayaran tunai saat Anda Check-In di hotel.");
                window.location.href = "homeuser.php"; 
                
            } else if (respon === "ERROR_AUTH") {
                alert("Sesi Anda telah habis. Silakan login kembali.");
                window.location.href = "login.php"; 
                
            } else {
                alert(respon);
                btnKonfirmasi.disabled = false;
                btnKonfirmasi.innerHTML = "Konfirmasi & Lanjutkan";
            }
        }
    };
    xhr.send(formData);
}