function loadKamarAdmin() {
    var tbody = document.getElementById("data-kamar");
    if (!tbody) return; 

    var apiUrl = "api/admin_read_kamar.php";
    var xhr = new XMLHttpRequest();
    xhr.open("GET", apiUrl, true);
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            tbody.innerHTML = xhr.responseText;
        }
    };
    xhr.send();
}

function tambahKamar() {
    var nomor_kamar = document.getElementById("input-nomor").value;
    var id_tipe = document.getElementById("input-tipe").value;
    var inputGambar = document.getElementById("input-gambar");

    var formData = new FormData();
    formData.append("nomor_kamar", nomor_kamar);
    formData.append("id_tipe", id_tipe);
    
    if (inputGambar.files.length > 0) {
        formData.append("gambar", inputGambar.files[0]);
    }

    var apiUrl = "api/admin_tambah_kamar.php";
    var xhr = new XMLHttpRequest();
    xhr.open("POST", apiUrl, true);
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            if (xhr.responseText.trim() === "SUKSES") {
                alert("Kamar berhasil ditambahkan!");
                document.getElementById("form-tambah-kamar").reset();
                loadKamarAdmin();
            } else {
                alert("Gagal menambahkan: " + xhr.responseText);
            }
        }
    };
    xhr.send(formData);
}

function updateKamar() {
    var id_kamar = document.getElementById("edit-id-kamar").value;
    var nomor_kamar = document.getElementById("edit-nomor").value;
    var id_tipe = document.getElementById("edit-tipe").value;
    var inputGambar = document.getElementById("edit-gambar");

    var formData = new FormData();
    formData.append("id_kamar", id_kamar);
    formData.append("nomor_kamar", nomor_kamar);
    formData.append("id_tipe", id_tipe);
    
    if (inputGambar.files.length > 0) {
        formData.append("gambar", inputGambar.files[0]);
    }

    var apiUrl = "api/admin_edit_kamar.php";
    var xhr = new XMLHttpRequest();
    xhr.open("POST", apiUrl, true);
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            if (xhr.responseText.trim() === "SUKSES") {
                alert("Perubahan kamar berhasil disimpan!");
                window.location.href = "admin_kamar.php";
            } else {
                alert("Gagal mengupdate: " + xhr.responseText);
            }
        }
    };
    xhr.send(formData);
}

function hapusKamar(id_kamar) {
    if (!confirm("Yakin ingin menghapus kamar ini secara permanen?")) return;

    var apiUrl = "api/admin_hapus_kamar.php";
    var xhr = new XMLHttpRequest();
    xhr.open("POST", apiUrl, true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            if (xhr.responseText.trim() === "SUKSES") {
                loadKamarAdmin(); 
            } else {
                alert("Gagal menghapus: " + xhr.responseText);
            }
        }
    };
    xhr.send("id_kamar=" + encodeURIComponent(id_kamar));
}

document.addEventListener("DOMContentLoaded", function () {
    var tbody = document.getElementById("data-kamar");
    if (tbody) {
        loadKamarAdmin();
    }
    
    var hamburger = document.querySelector(".hamburger");
    var sidebar = document.querySelector(".sidebar");
    
    if (hamburger && sidebar) {
        hamburger.addEventListener("click", function(event) {
            event.stopPropagation();
            document.body.classList.toggle("sidebar-toggled");
        });

        document.addEventListener("click", function(event) {
            if (document.body.classList.contains("sidebar-toggled")) {
                if (!sidebar.contains(event.target)) {
                    document.body.classList.remove("sidebar-toggled");
                }
            }
        });
    }
});