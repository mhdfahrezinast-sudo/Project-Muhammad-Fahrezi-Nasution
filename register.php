<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="css/register.css">
</head>
<body>
  <form class="form" action="proses_register.php" method="POST">
    <p class="title">Register</p>
    <p class="message">Signup now and get full access to our app. </p>

    <label>
        <input class="input" type="text" name="nama" placeholder="" required="">
        <span>Full Name</span>
    </label>   
    <label>
        <input class="input" type="email" name="email" placeholder="" required="">
        <span>Email</span>
    </label> 
        
    <label>
        <input class="input" type="password" name="password" placeholder="" required="">
        <span>Password</span>
    </label>
    <label>
        <input class="input" type="password" name="confirm_password" placeholder="" required="">
        <span>Confirm password</span>
    </label>
    
    <label>
        <input class="input" type="text" name="nomor_telepon" placeholder="" required="">
        <span>Phone Number</span>
    </label>

    <button type="submit" class="submit">Submit</button>
    <p class="signin">Already have an account ? <a href="login.php">Signin</a> </p>
</form>  
</body>
</html>