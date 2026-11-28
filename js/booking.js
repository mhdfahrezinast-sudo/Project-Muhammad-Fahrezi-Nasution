
document.addEventListener("DOMContentLoaded", function () {
    var checkinInput = document.getElementById("checkin");
    var checkoutInput = document.getElementById("checkout");
    var displayDurasi = document.getElementById("displayDurasi");
    var displayTotal = document.getElementById("displayTotal");
    var btnKonfirmasi = document.getElementById("btnKonfirmasi");
    var form = document.getElementById("bookingForm");
    var bookingData = document.getElementById("bookingData");

    var namaInput = document.getElementById("namaLengkap");
    var emailInput = document.getElementById("email");
    var teleponInput = document.getElementById("telepon");

    var errorNama = document.getElementById("errorNama");
    var errorEmail = document.getElementById("errorEmail");
    var errorTelepon = document.getElementById("errorTelepon");
    var errorCheckin = document.getElementById("errorCheckin");
    var errorCheckout = document.getElementById("errorCheckout");

    if (!bookingData || !form) return;

    var hargaPerMalam = parseInt(bookingData.getAttribute("data-harga"));
    var statusKamar = parseInt(bookingData.getAttribute("data-status"));

    // Mengambil tanggal hari ini
    var today = new Date();
    today.setMinutes(today.getMinutes() - today.getTimezoneOffset());
    var tanggalHariIni = today.toISOString().split("T")[0];

    checkinInput.setAttribute("min", tanggalHariIni);

    // Menampilkan error
    function tampilError(input, error, pesan) {
        input.classList.add("input-error");
        error.textContent = pesan;
    }

    // Menghapus error
    function hapusError(input, error) {
        input.classList.remove("input-error");
        error.textContent = "";
    }

    // Validasi nama
    function validasiNama() {
        if (namaInput.value.trim() === "") {
            tampilError(namaInput, errorNama, "Nama lengkap wajib diisi.");
            return false;
        }

        hapusError(namaInput, errorNama);
        return true;
    }

    // Validasi email
    function validasiEmail() {
        var polaEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (emailInput.value.trim() === "") {
            tampilError(emailInput, errorEmail, "Email wajib diisi.");
            return false;
        }

        if (!polaEmail.test(emailInput.value.trim())) {
            tampilError(emailInput, errorEmail, "Format email tidak valid.");
            return false;
        }

        hapusError(emailInput, errorEmail);
        return true;
    }

    // Validasi nomor telepon
    function validasiTelepon() {
        var polaTelepon = /^[0-9+\-\s]{8,15}$/;

        if (teleponInput.value.trim() === "") {
            tampilError(teleponInput, errorTelepon, "Nomor telepon wajib diisi.");
            return false;
        }

        if (!polaTelepon.test(teleponInput.value.trim())) {
            tampilError(teleponInput, errorTelepon, "Nomor telepon tidak valid.");
            return false;
        }

        hapusError(teleponInput, errorTelepon);
        return true;
    }

    // Validasi check-in
    function validasiCheckin() {
        if (checkinInput.value === "") {
            tampilError(checkinInput, errorCheckin, "Tanggal Check-In wajib dipilih.");
            return false;
        }

        if (checkinInput.value < tanggalHariIni) {
            tampilError(checkinInput, errorCheckin, "Check-In tidak boleh sebelum hari ini.");
            return false;
        }

        hapusError(checkinInput, errorCheckin);
        return true;
    }

    // Validasi check-out
    function validasiCheckout() {
        if (checkoutInput.value === "") {
            tampilError(checkoutInput, errorCheckout, "Tanggal Check-Out wajib dipilih.");
            return false;
        }

        if (checkinInput.value && checkoutInput.value <= checkinInput.value) {
            tampilError(checkoutInput, errorCheckout, "Check-Out harus setelah Check-In.");
            return false;
        }

        hapusError(checkoutInput, errorCheckout);
        return true;
    }

    // Validasi semua input
    function validasiForm() {
        var validNama = validasiNama();
        var validEmail = validasiEmail();
        var validTelepon = validasiTelepon();
        var validCheckin = validasiCheckin();
        var validCheckout = validasiCheckout();

        return validNama && validEmail && validTelepon && validCheckin && validCheckout;
    }

    // Menghapus error saat pengguna mulai mengetik
    namaInput.addEventListener("input", validasiNama);
    emailInput.addEventListener("input", validasiEmail);
    teleponInput.addEventListener("input", validasiTelepon);

    checkinInput.addEventListener("change", function () {
        validasiCheckin();

        if (checkinInput.value) {
            var minOut = new Date(checkinInput.value);
            minOut.setDate(minOut.getDate() + 1);

            var tahun = minOut.getFullYear();
            var bulan = String(minOut.getMonth() + 1).padStart(2, "0");
            var hari = String(minOut.getDate()).padStart(2, "0");

            checkoutInput.min = tahun + "-" + bulan + "-" + hari;

            // Reset check-out jika tidak sesuai tanggal check-in
            if (checkoutInput.value && checkoutInput.value <= checkinInput.value) {
                checkoutInput.value = "";
            }
        } else {
            checkoutInput.removeAttribute("min");
        }

        validasiCheckout();
        hitungTotal();
    });

    checkoutInput.addEventListener("change", function () {
        validasiCheckout();
        hitungTotal();
    });

    // Menghitung durasi dan total harga
    function hitungTotal() {
        var valIn = checkinInput.value;
        var valOut = checkoutInput.value;

        if (valIn && valOut) {
            var dateIn = new Date(valIn);
            var dateOut = new Date(valOut);

            var selisihWaktu = dateOut.getTime() - dateIn.getTime();
            var selisihHari = Math.ceil(selisihWaktu / (1000 * 60 * 60 * 24));

            if (selisihHari > 0) {
                displayDurasi.textContent = selisihHari + " Malam";

                var total = selisihHari * hargaPerMalam;
                displayTotal.textContent = "Rp " + total.toLocaleString("id-ID");

                btnKonfirmasi.disabled = statusKamar !== 1;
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

    // Proses ketika tombol booking ditekan
    window.validasiBooking = function () {
        if (!validasiForm()) {
            return;
        }

        if (statusKamar !== 1) {
            alert("Maaf, kamar tidak tersedia.");
            return;
        }

        prosesBookingAJAX();
    };

    // Mengirim data booking ke server
    window.prosesBookingAJAX = function () {
        btnKonfirmasi.disabled = true;
        btnKonfirmasi.innerHTML =
            '<i class="fa-solid fa-spinner fa-spin"></i> Memproses...';

        var formData = new FormData(form);
        var xhr = new XMLHttpRequest();

        xhr.open("POST", "api/user_booking.php", true);

        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4) {
                if (xhr.status === 200) {
                    var respon = xhr.responseText.trim();

                    if (respon === "SUKSES") {
                        alert("Pemesanan berhasil! Silakan lakukan pembayaran tunai saat Check-In.");
                        window.location.href = "index.php";
                    } else if (respon === "ERROR_AUTH") {
                        alert("Sesi Anda telah habis. Silakan login kembali.");
                        window.location.href = "login.php";
                    } else {
                        alert(respon);
                        btnKonfirmasi.disabled = false;
                        btnKonfirmasi.innerHTML = "Konfirmasi & Lanjutkan";
                    }
                } else {
                    alert("Terjadi kesalahan pada server. Silakan coba kembali.");
                    btnKonfirmasi.disabled = false;
                    btnKonfirmasi.innerHTML = "Konfirmasi & Lanjutkan";
                }
            }
        };

        xhr.send(formData);
    };
});
