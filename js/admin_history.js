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
    var tbody = document.getElementById("data-history");
    if (tbody) {
        loadHistoryAdmin();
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