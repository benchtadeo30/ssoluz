 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="./css/header.css">
    <link rel="stylesheet" href="./css/login.css">
    <link rel="icon" href="./assets/logo.jpg" type="image/x-icon">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons"
      rel="stylesheet">
</head>
<body>

 <?php include 'header.php' ?>
    <div class="login-content">
        <img src="./assets/coffee.png" alt="" width="120">
         <form action="<?php $_SERVER['PHP_SELF'] ?>" method="post">
        <div class="login-heading">
            <h1>Welcome Back</h1>
        <p>Sign in to your account to continue your experience.</p>
        </div>
        <div class="login-input">
            <div class="login-content">
                <label for="email_phone">EMAIL ADDRESS OR PHONE NUMBER</label>
                <input type="text" id="email_phone" name="email_phone">
            </div>
            <div class="login-content">
                <label for="password">PASSWORD </label>
                <input type="password" id="password" name="password">
            </div>
            <div class="rememberme-container">
               <div class="rememberme-content">
                <input type="radio" name="rememberme" id="rememberme">
                <label for="rememberme">Remember me</label>
               </div>
                <a href="">Forgot password?</a>
            </div>
        </div>
        <button type="submit">Login</button>
           <a href="registration.php">Don't have an account? <span class="signup-text">Sign up here</span></a>
    </form>
    </div>
    
    <div class="tagline-contents">
        <h1>Ssoluz</h1>
        <span class="cafe">CAFE <span class="dot">•</span> STUDIO</span>
        <span class="material-icons">
    format_quote
    </span>
        <p class="quote">"Lorem ipsum dolor sit, amet consectetur adipisicing elit. Saepe quis consectetur reprehenderit. Iusto, veritatis! Ipsa iste illum doloremque magni est id, asperiores mollitia, aperiam minus assumenda eligendi cum, quam reprehenderit!"</p>
        <p class="quote-title">CRAFTING MOMENTS SINCE 2024</p>
    </div>
</body>
</html>