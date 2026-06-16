function loadDashboardAdmin() {
    var wadah = document.getElementById("data-dashboard");
    if (!wadah) return;

    var apiUrl = "api/admin_read_dashboard.php";

    var xhr = new XMLHttpRequest();
    xhr.open("GET", apiUrl, true);
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            wadah.innerHTML = xhr.responseText;
        }
    };
    xhr.send();
}

document.addEventListener("DOMContentLoaded", function () {
    
    var hamburger = document.querySelector(".hamburger");
    if (hamburger) {
        hamburger.addEventListener("click", function() {
            document.body.classList.toggle("sidebar-toggled");
        });
    }

    loadDashboardAdmin();

});