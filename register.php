<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Ho-Telyu</title>
    <link rel="stylesheet" href="css/register.css">
</head>
<body>
  <form class="form" id="formRegister" onsubmit="event.preventDefault(); prosesRegisterAJAX();">
    <p class="title">Register</p>
    <p class="message">Signup now and get full access to our app. </p>

    <div id="notifRegister"></div>

    <label>
        <input class="input" type="text" name="nama" placeholder="" required="">
        <span>Full Name</span>
    </label>   
    <label>
        <input class="input" type="email" name="email" placeholder="" required="">
        <span>Email</span>
    </label> 
        
    <label>
        <input class="input" type="password" id="reg_password" name="password" placeholder="" required="">
        <span>Password</span>
    </label>
    <label>
        <input class="input" type="password" id="reg_confirm" name="confirm_password" placeholder="" required="">
        <span>Confirm password</span>
    </label>
    
    <label>
        <input class="input" type="text" name="telepon" placeholder="" required="">
        <span>Phone Number</span>
    </label>

    <button type="submit" id="btnRegister" class="submit">Submit</button>
    <p class="signin">Already have an account ? <a href="login.php">Signin</a> </p>
  </form>  

  <script src="js/auth.js"></script>
</body>
</html>