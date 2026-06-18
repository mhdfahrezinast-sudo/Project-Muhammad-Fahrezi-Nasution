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
    loadDashboardAdmin();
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