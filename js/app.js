
function ambilFasilitas() {
    var container = document.getElementById("container-fasilitas");
    if (!container) return; 

    var apiUrl = "api/get_fasilitas.php";

    var xhr = new XMLHttpRequest();
    xhr.open("GET", apiUrl, true);
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            container.innerHTML = xhr.responseText;
        }
    };
    xhr.send();
}

function ambilKamar(tipeKamar, elementId) {
    var container = document.getElementById(elementId);
    if (!container) return; 

    var apiUrl = "api/get_kamar.php?tipe=" + encodeURIComponent(tipeKamar);

    var xhr = new XMLHttpRequest();
    xhr.open("GET", apiUrl, true);
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            container.innerHTML = xhr.responseText;
        }
    };
    xhr.send();
}

function kirimPesanSupport() {
    var nama = document.getElementById("input-nama").value;
    var email = document.getElementById("input-email").value;
    var subjek = document.getElementById("input-subjek").value;
    var pesan = document.getElementById("input-pesan").value;
    var notif = document.getElementById("notif-pesan");

    if (nama.trim() === "" || email.trim() === "" || pesan.trim() === "") {
        alert("Mohon lengkapi seluruh formulir bantuan!");
        return;
    }

    var apiUrl = "api/kirim_pesan.php";

    var xhr = new XMLHttpRequest();
    xhr.open("POST", apiUrl, true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            notif.innerHTML = xhr.responseText;
            notif.style.display = "block";
            
            if (xhr.responseText.indexOf("berhasil") !== -1) {
                document.getElementById("form-support").reset();
            }
        }
    };

    var params = "nama=" + encodeURIComponent(nama) +
                 "&email=" + encodeURIComponent(email) +
                 "&subjek=" + encodeURIComponent(subjek) +
                 "&pesan=" + encodeURIComponent(pesan);
    xhr.send(params);
}

document.addEventListener("DOMContentLoaded", function () {
    ambilFasilitas();
    ambilKamar("Single", "container-single");
    ambilKamar("Double", "container-double");

    var hamburger = document.querySelector(".hamburger");
    var sidebar = document.querySelector(".sidebar");


    if (hamburger) {
        hamburger.addEventListener("click", function(event) {
            event.stopPropagation();
            document.body.classList.toggle("sidebar-toggled");
        });
    }

    document.addEventListener("click", function(event) {
        if (document.body.classList.contains("sidebar-toggled")) {
            
            if (sidebar && !sidebar.contains(event.target)) {
          
                document.body.classList.remove("sidebar-toggled");
            }
        }
    });

    const faqToggles = document.querySelectorAll('.faq-toggle');

    faqToggles.forEach(toggle => {
        toggle.addEventListener('click', function() {
            this.classList.toggle('active');

            const content = this.nextElementSibling;

            if (content.style.display === "block") {
                content.style.display = "none";
            } else {
                content.style.display = "block";
            }
        });
    });
});