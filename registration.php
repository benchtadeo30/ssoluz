<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <link rel="stylesheet" href="./css/header.css">
    <link rel="stylesheet" href="./css/registration.css">
    <link rel="icon" href="./assets/logo.jpg" type="image/x-icon">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons"
      rel="stylesheet">
</head>
<body>
<?php include 'header.php' ?>
    <div class="registration-content">
         <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post">
        <div class="registration-heading">
            <h1>Create Account</h1>
        <p>Join the Ssoluz community for an elevated experience.</p>
        </div>
        <div class="registration-input">
           <div class="username">
             <div class="input-field">
                <label for="fname">FIRSTNAME </label>
                <input type="text" id="fname" name="fname">
            </div>
            <div class="input-field">
                <label for="lname">LASTNAME </label>
                <input type="text" id="lname" name="lname">
            </div>
           </div>
            <div>
                <label for="email">EMAIL </label>
                <input type="email" id="email" name="email">
            </div>
            <div>
                <label for="password">PASSWORD </label>
                <input type="password" id="password" name="password">
            </div>
            <div>
                <label for="cfm_password">CONFIRM PASSWORD </label>
                <input type="password" id="cfm_password" name="cfm_password">
            </div>
        </div>
        <button type="submit">Sign Up</button>
           <a href="login.php">Already have an account? <span class="signin-text">Sign in here</span></a>
    </form>
    </div>
    
    <div class="tagline-contents">
        <h1>Ssoluz</h1>
        <span class="cafe">CAFE <span class="dot">•</span> STUDIO</span>
        <span class="material-icons">
format_quote
</span>
        <p class="quote">"Lorem ipsum dolor sit, amet consectetur adipisicing elit. Saepe quis consectetur reprehenderit. Iusto, veritatis! Ipsa iste illum doloremque magni est id, asperiores mollitia, aperiam minus assumenda eligendi cum, quam reprehenderit!"</p>
        <p class="quote-title">THE SSOLUZ STUDIO CAFE</p>
    </div>
</body>
</html>