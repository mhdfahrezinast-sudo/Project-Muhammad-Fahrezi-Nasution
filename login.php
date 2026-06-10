<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="css/register.css"> 
</head>
<body>
  <form class="form" action="proses_login.php" method="POST">
    <p class="title">Login</p>
    <p class="message">Welcome back! Please login to your account.</p>

    <label>
        <input class="input" type="email" name="email" placeholder="" required="">
        <span>Email</span>
    </label> 
        
    <label>
        <input class="input" type="password" name="password" placeholder="" required="">
        <span>Password</span>
    </label>

    <button type="submit" class="submit">Login</button>
    <p class="signin">Don't have an account? <a href="register.php">Register here</a></p>
</form>  
</body>
</html>