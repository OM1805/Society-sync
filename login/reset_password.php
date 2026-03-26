<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="boxicons/css/boxicons.min.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="style.css">
    <title>Reset Password - Society Sync</title>
</head>

<?php
include('../session/session_start.php');
include('../database/connection.php');

$token = isset($_GET['token']) ? $_GET['token'] : '';
$error = isset($_SESSION['reset_error']) ? $_SESSION['reset_error'] : '';
unset($_SESSION['reset_error']);

if (empty($token)) {
    $_SESSION['reset_error'] = "Invalid or missing token.";
    header("location: forgot_password.php");
    exit();
}

// Verify token
$sql = "SELECT * FROM user WHERE reset_token = '$token' AND token_expiry > NOW()";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    $_SESSION['reset_error'] = "Invalid or expired token.";
    header("location: forgot_password.php");
    exit();
}
?>

<body>
    <div class="wrapper">
        <form action="validation.php" method="POST">
            <input type="hidden" name="action" value="reset_password">
            <input type="hidden" name="token" value="<?php echo $token; ?>">
            <div class="form-box">
                <div class="login-container" id="login" style="left: 4px; opacity: 1;">
                    <div class="top">
                        <header>Reset Password</header>
                    </div>
                    <?php if ($error): ?>
                        <div style="color: #ff4d4d; background: rgba(255,255,255,0.2); padding: 10px; margin-bottom: 15px; border-radius: 5px; font-size: 14px;">
                            <?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                    <div class="input-box" style=" padding: 1.2px;">
                        <input type="password" class="input-field" placeholder="New Password" name="password" required>
                        <i class="bx bx-lock-alt"></i>
                    </div>
                    <div class="input-box" style=" padding: 1.2px;">
                        <input type="password" class="input-field" placeholder="Confirm Password" name="confirm_password" required>
                        <i class="bx bx-lock-alt"></i>
                    </div>
                    <div class="input-box" style=" padding: 1.2px;">
                        <input type="submit" class="submit" value="Update Password">
                    </div>
                </div>
            </div>
        </form>
    </div>
</body>

</html>
