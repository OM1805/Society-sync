<?php
include("../session/session_start.php");
$loginError = isset($_SESSION['login_error']) ? $_SESSION['login_error'] : '';
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../login/boxicons/css/boxicons.min.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="../login/style.css">
    <title>Security Login - Society Sync</title>
</head>

<body>
    <div class="wrapper">
        <form action="validation.php" method="POST">
            <input type="hidden" name="action" value="login">
            <div class="form-box">
                <div class="login-container" id="login">
                    <div class="top">
                        <header>Security Module Login</header>
                    </div>
                    <?php if (!empty($loginError)): ?>
                        <div style="color: red; text-align: center; margin-bottom: 10px;">
                            <?php echo htmlspecialchars($loginError); ?>
                        </div>
                    <?php endif; ?>
                    <div class="input-box" style="padding: 1.2px;">
                        <input type="email" class="input-field" placeholder="Email" name="e-mail" required>
                        <i class="bx bx-user"></i>
                    </div>
                    <div class="input-box">
                        <input type="password" class="input-field" placeholder="Password" name="password" required>
                        <i class="bx bx-lock-alt"></i>
                    </div>
                    <div class="input-box" style="padding: 1.2px;">
                        <input type="submit" class="submit" value="Login">
                    </div>
                    <div class="two-col">
                        <div class="one">
                            <input type="checkbox" id="login-check">
                            <label for="login-check">Remember Me</label>
                        </div>
                    </div>
                    <div style="text-align: center; margin-top: 15px;">
                        <a href="../login/index.php" style="color: #007bff;">Back to Main Login</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</body>

</html>
