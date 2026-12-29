<?php
session_start();

$valid_email = "admin@gmail.com";
$valid_password = "admin123";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    if ($email === $valid_email && $password === $valid_password) {
        $_SESSION['user_id'] = 001; 
        $_SESSION['user_name'] = 'Admin';
        header("Location:home.php");
        exit();
    } else {
        $error_message = "Incorrect Email or Password!!!";
    }
}
?>

<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechLeap Academy Management system</title>
    <link rel="stylesheet" type="text/css" href="../css/loginstyle.css">
</head>
<script></script>
<body>
<form role="form" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" name="loginform">
    <fieldset>
        <legend style="font-size:50px">Admin Login</legend>
        <div>
            <label for="name">Email</label>
            <input type="text" name="email" placeholder="Your Email" required/>
        </div>
        <div>
            <label for="name">Password</label>
            <input type="password" name="password" placeholder="Your Password" required/>
        </div>
        <div>
            <input type="submit" name="login" value="Login"/>
        </div>
    </fieldset>
</form>
<div style="color:black;">
        <b>Explore more? </b>&nbsp;<a href="../index.php">Back to home</a>
    </div><br><br>
</body>
</html>
