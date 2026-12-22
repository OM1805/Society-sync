<?php
session_start();
include(__DIR__ . "/../database/connection.php");
include(__DIR__ . "/../mail_config.php");

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['e-mail'];
    
    // Check if email exists
    $sql = "SELECT password FROM user WHERE email='$email'";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $password = $row['password'];
        
        $subject = "Your Password Recovery - Society Sync";
        $body = "<h2>Password Recovery</h2><p>You requested your password. Your password is: <strong>$password</strong></p><br><p>Please login and change your password if needed.</p>";
        
        if (sendMail($email, $subject, $body)) {
            $msg = "<div style='color: green; margin-bottom: 10px; text-align: center;'>Password sent to your email successfully!</div>";
        } else {
            $msg = "<div style='color: red; margin-bottom: 10px; text-align: center;'>Failed to send email. Ensure you have configured Google App Passwords properly.</div>";
        }
    } else {
        $msg = "<div style='color: red; margin-bottom: 10px; text-align: center;'>Email is not registered!</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="boxicons/css/boxicons.min.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="style.css">
    <title>Forgot Password - Society Sync</title>
</head>
<body>
    <div class="wrapper">
        <form action="forgot-password.php" method="POST">
            <div class="form-box">
                <div class="login-container" id="login" style="left: 4px; opacity: 1;">
                    <div class="top">
                        <span>Remembered your password? <a href="index.php">Login</a></span>
                        <header>Forgot Password</header>
                    </div>
                    <?php echo $msg; ?>
                    <div class="input-box">
                        <input type="email" class="input-field" placeholder="Enter your registered Email" name="e-mail" required>
                        <i class="bx bx-envelope"></i>
                    </div>
                    <div class="input-box" style="padding: 1.2px;">
                        <input type="submit" class="submit" value="Send Password">
                    </div>
                </div>
            </div>
        </form>
    </div>
</body>
</html>
