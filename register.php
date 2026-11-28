<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Ho-Telyu</title>
    <link rel="stylesheet" href="css/register.css">
</head>
<body>
    <form class="form" id="formRegister"
        onsubmit="event.preventDefault(); validasiRegister();">

        <p class="title">Register</p>
        <p class="message">Create your account to start booking your stay at Ho-Telyu.</p>

        <div id="notifRegister" role="alert" aria-live="polite"></div>

        <!-- Full Name -->
        <small class="helper-text">Enter your full name.</small>
        <label>
            <input class="input" type="text" name="nama"
                placeholder=" " required autocomplete="name">
            <span>Full Name</span>
        </label>

        <!-- Email -->
        <small class="helper-text">Use an active email address.</small>
        <label>
            <input class="input" type="email" name="email"
                placeholder=" " required autocomplete="email">
            <span>Email</span>
        </label>

        <!-- Password -->
        <small class="helper-text">Password must contain at least 8 characters.</small>
        <label>
            <input class="input" type="password" id="reg_password"
                name="password" placeholder=" " required
                minlength="8" autocomplete="new-password">
            <span>Password</span>
        </label>

        <!-- Confirm Password -->
        <small class="helper-text">Re-enter your password to confirm.</small>
        <label>
            <input class="input" type="password" id="reg_confirm"
                name="confirm_password" placeholder=" " required
                autocomplete="new-password">
            <span>Confirm Password</span>
        </label>

        <!-- Phone Number -->
        <small class="helper-text">Enter a phone number we can reach you at.</small>
        <label>
            <input class="input" type="tel" name="telepon"
                placeholder=" " required autocomplete="tel">
            <span>Phone Number</span>
        </label>

        <button type="submit" id="btnRegister" class="submit">
            Create Account
        </button>

        <p class="signin">
            Already have an account?
            <a href="login.php">Sign in</a>
        </p>
    </form>

    <script src="js/auth.js"></script>

    <script>
        function validasiRegister() {
            const password = document.getElementById('reg_password').value;
            const confirmPassword = document.getElementById('reg_confirm').value;
            const notif = document.getElementById('notifRegister');

            if (password !== confirmPassword) {
                notif.innerHTML = `
                    <p style="color: #dc3545;">
                        Passwords do not match. Please try again.
                    </p>
                `;
                document.getElementById('reg_confirm').focus();
                return;
            }

            notif.innerHTML = '';

            // Jalankan fungsi register AJAX yang sudah ada
            prosesRegisterAJAX();
        }
    </script>
</body>
</html>