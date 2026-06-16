function loadHistoryAdmin() {
    var tbody = document.getElementById("data-history");
    if (!tbody) return;

    var apiUrl = "api/admin_read_history.php";

    var xhr = new XMLHttpRequest();
    xhr.open("GET", apiUrl, true);
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            tbody.innerHTML = xhr.responseText;
        }
    };
    xhr.send();
}

document.addEventListener("DOMContentLoaded", function () {
    
    // Logika Toggle Sidebar
    var hamburger = document.querySelector(".hamburger");
    if (hamburger) {
        hamburger.addEventListener("click", function() {
            document.body.classList.toggle("sidebar-toggled");
        });
    }

    // Muat Tabel
    var tbody = document.getElementById("data-history");
    if (tbody) {
        loadHistoryAdmin();
    }
});