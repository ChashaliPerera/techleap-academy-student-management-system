<?php
session_start();
include "../database/db_connect.php";

if (isset($_POST['login'])) {
    // Get user input and escape special characters
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Fetch lecturer details from the Lecturer table
    $result = mysqli_query($conn, "SELECT * FROM Lecturer WHERE email = '$email'");

    if ($row = mysqli_fetch_array($result)) {
        // Verify the entered password against the stored password
        if ($password == $row['password']) {
            // Store lecturer information in session variables
            $_SESSION['lecturer_id'] = $row['lecturer_id'];
            $_SESSION['lecturer_name'] = $row['lecturer_name'];

            // Redirect to the lecturer's homepage
            header("Location: home.php");
            exit();
        } else {
            // Error message for incorrect password
            $error_message = "Incorrect Password!";
        }
    } else {
        // Error message for incorrect email
        $error_message = "Email not found!";
    }
}
?>

<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechLeap Lecturer Login</title>
    <link rel="stylesheet" type="text/css" href="../css/loginstyle.css"> 
</head>
<body style="background: url('computer_background.png'); background-size: cover; background-repeat: no-repeat;">

    <form role="form" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" name="loginform">
        <fieldset>
            <legend style="font-size:50px">Lecturer Login</legend>                        
            <div>
                <label for="email">Email</label>
                <input type="email" name="email" placeholder="Your Email" required />
            </div>    
            <div>
                <label for="password">Password</label>
                <input type="password" name="password" placeholder="Your Password" required />
            </div>    
            <div>
                <input type="submit" name="login" value="Login"/>
            </div>
        </fieldset>
    </form>
    
    <div style="color:black;">
        <b>New User? </b>&nbsp;<a href="lecturer_register.php">Sign Up Here</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="../index.php">Explore more</a>
    </div><br><br>

    <div>
        <?php
        if (isset($error_message)) {
            echo '<div class="error-message">' . $error_message . '</div>';
        }
        ?>
    </div>
</body>
</html>
