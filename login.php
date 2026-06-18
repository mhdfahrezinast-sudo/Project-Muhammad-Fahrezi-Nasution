<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Ho-Telyu</title>
    <link rel="stylesheet" href="css/register.css"> 
</head>
<body>
  <form class="form" id="formLogin" onsubmit="event.preventDefault(); prosesLoginAJAX();">
    <p class="title">Login</p>
    <p class="message">Welcome back! Please login to your account.</p>

    <div id="notifLogin"></div>

    <label>
        <input class="input" type="email" name="email" placeholder="" required="">
        <span>Email</span>
    </label> 
        
    <label>
        <input class="input" type="password" name="password" placeholder="" required="">
        <span>Password</span>
    </label>

    <button type="submit" id="btnLogin" class="submit">Login</button>
    <p class="signin">Don't have an account? <a href="register.php">Register here</a></p>
  </form>  

  <script src="js/auth.js?v=2"></script>
</body>
</html>