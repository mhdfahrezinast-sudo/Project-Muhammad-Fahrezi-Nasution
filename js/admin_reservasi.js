function loadReservasiAdmin() {
    var tbody = document.getElementById("data-reservasi");
    if (!tbody) return;

    var apiUrl = "api/admin_read_reservasi.php";

    var xhr = new XMLHttpRequest();
    xhr.open("GET", apiUrl, true);
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            tbody.innerHTML = xhr.responseText;
        }
    };
    xhr.send();
}

function prosesCheckIn(id_reservasi) {
    if (!confirm("Terima pembayaran dan lakukan Check-in untuk tamu ini?")) return;
    prosesAksiReservasi(id_reservasi, 'Check-in');
}

function prosesCheckOut(id_reservasi) {
    if (!confirm("Tamu akan Check-out. Reservasi ditandai Selesai dan kamar akan kembali Kosong/Tersedia. Lanjutkan?")) return;
    prosesAksiReservasi(id_reservasi, 'Selesai');
}

function batalkanReservasi(id_reservasi) {
    if (!confirm("Yakin ingin MEMBATALKAN reservasi ini? Kamar akan dikosongkan secara paksa.")) return;
    prosesAksiReservasi(id_reservasi, 'Batal');
}

function prosesAksiReservasi(id_reservasi, aksi) {
    var apiUrl = "api/admin_aksi_reservasi.php";

    var xhr = new XMLHttpRequest();
    xhr.open("POST", apiUrl, true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            if (xhr.responseText.trim() === "SUKSES") {
                loadReservasiAdmin(); 
            } else {
                alert(xhr.responseText);
            }
        }
    };
    xhr.send("id_reservasi=" + encodeURIComponent(id_reservasi) + "&aksi=" + encodeURIComponent(aksi));
}

document.addEventListener("DOMContentLoaded", function () {
    var hamburger = document.querySelector(".hamburger");
    if (hamburger) {
        hamburger.addEventListener("click", function() {
            document.body.classList.toggle("sidebar-toggled");
        });
    }

    var tbody = document.getElementById("data-reservasi");
    if (tbody) {
        loadReservasiAdmin();
    }
});