function prosesLoginAJAX() {
    var form = document.getElementById("formLogin");
    var btnSubmit = document.getElementById("btnLogin");
    var notif = document.getElementById("notifLogin");

    btnSubmit.disabled = true;
    btnSubmit.innerHTML = 'Memeriksa...';

    var formData = new FormData(form);
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "api/user_login.php", true);
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            var respon = xhr.responseText.trim();
            if (respon === "SUKSES_ADMIN") {
                window.location.href = "dashboard_admin.php"; 
            } else if (respon === "SUKSES_PELANGGAN") {
                window.location.href = "homeuser.php"; 
            } else {
                notif.innerHTML = '<div style="color: #c53030; background: #fff5f5; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 14px; text-align: center; border: 1px solid #feb2b2;">' + respon + '</div>';
                btnSubmit.disabled = false;
                btnSubmit.innerHTML = 'Login';
            }
        }
    };
    xhr.send(formData);
}

function prosesRegisterAJAX() {
    var form = document.getElementById("formRegister");
    var btnSubmit = document.getElementById("btnRegister");
    var notif = document.getElementById("notifRegister");
    
    var pass = document.getElementById("reg_password").value;
    var confirm = document.getElementById("reg_confirm").value;

    if (pass !== confirm) {
        notif.innerHTML = '<div style="color: #c53030; background: #fff5f5; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 14px; text-align: center; border: 1px solid #feb2b2;">Konfirmasi Password tidak cocok!</div>';
        return;
    }

    btnSubmit.disabled = true;
    btnSubmit.innerHTML = 'Mendaftarkan...';

    var formData = new FormData(form);
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "api/user_register.php", true);
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            var respon = xhr.responseText.trim();

            if (respon === "SUKSES") {
                alert("Pendaftaran berhasil! Silakan login dengan akun baru Anda.");
                window.location.href = "login.php"; 
            } else {
                notif.innerHTML = '<div style="color: #c53030; background: #fff5f5; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 14px; text-align: center; border: 1px solid #feb2b2;">' + respon + '</div>';
                btnSubmit.disabled = false;
                btnSubmit.innerHTML = 'Submit';
            }
        }
    };
    xhr.send(formData);
}