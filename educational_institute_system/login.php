<?php
session_start();
include "database/db_connect.php";

if (isset($_POST['login'])) {
    // Get user input and escape special characters
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Update SQL query to match Student table
    $result = mysqli_query($conn, "SELECT * FROM student WHERE email = '$email' AND password = '$password'");

    if ($row = mysqli_fetch_array($result)) {
        // Store student information in session variables
        $_SESSION['student_id'] = $row['student_id'];
        $_SESSION['student_name'] = $row['name'];
        
        // Redirect to the student's homepage
        header("Location: student/studenthome.php");
        exit();
    } else {
        // Error message if login fails
        $error_message = "Incorrect Email or Password!!!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechLeap Student Login</title>
    <link rel="stylesheet" type="text/css" href="css/loginstyle.css"> 
</head>
<body style="background: url('computer_background.png'); background-size: cover; background-repeat: no-repeat;">

    <form role="form" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" name="loginform">
        <fieldset>
            <legend style="font-size:50px">Student Login</legend>                        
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
    
    <div style="color:black; text-align: center; margin-top: 20px;">
        <a href="register.php" style="text-decoration: none; background-color: #ff6600; color: white; padding: 10px 20px; border-radius: 5px; font-weight: bold; display: inline-block; transition: background-color 0.3s; margin: 0 10px;">Sign Up Here</a>
        <a href="admin/adminlogin.php" style="text-decoration: none; background-color: #ff6600; color: white; padding: 10px 20px; border-radius: 5px; font-weight: bold; display: inline-block; transition: background-color 0.3s; margin: 0 10px;">ADMIN</a>
        <a href="lecturer/lecturerlogin.php" style="text-decoration: none; background-color: #ff6600; color: white; padding: 10px 20px; border-radius: 5px; font-weight: bold; display: inline-block; transition: background-color 0.3s; margin: 0 10px;">LECTURER</a>
    </div>

    <div style="text-align: center; margin-top: 20px;">
        <button style="background-color: #ff6600; color: white; padding: 10px 20px; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; transition: background-color 0.3s;" onclick="window.location.href='index.php'">Back to Home</button>
    </div>

    <div>
        <?php
        if (isset($error_message)) {
            echo '<div class="error-message">' . $error_message . '</div>';
        }
        ?>
    </div>
</body>
</html>

