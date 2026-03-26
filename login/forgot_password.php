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

<?php
include('../session/session_start.php');
$message = isset($_SESSION['reset_message']) ? $_SESSION['reset_message'] : '';
$error = isset($_SESSION['reset_error']) ? $_SESSION['reset_error'] : '';
$emailPreview = isset($_SESSION['reset_email_preview']) ? $_SESSION['reset_email_preview'] : null;
unset($_SESSION['reset_message']);
unset($_SESSION['reset_error']);
unset($_SESSION['reset_email_preview']);
?>

<body>
    <div class="wrapper">
        <form action="validation.php" method="POST">
            <input type="hidden" name="action" value="forgot_password">
            <div class="form-box">
                <div class="login-container" id="login" style="left: 4px; opacity: 1;">
                    <div class="top">
                        <span>Retrieve your credentials</span>
                        <header>Forgot Password</header>
                    </div>
                    <?php if ($message): ?>
                        <div style="color: #fff; background: rgba(0, 150, 0, 0.3); padding: 15px; margin-bottom: 20px; border-radius: 15px; font-size: 14px; border: 1px solid rgba(255,255,255,0.2); backdrop-filter: blur(5px);">
                            <i class="bx bx-check-circle" style="font-size: 18px; margin-right: 5px; vertical-align: middle;"></i>
                            <?php echo $message; ?>
                        </div>
                        <?php if ($emailPreview): ?>
                            <!-- Dynamic Gmail Button -->
                            <div style="margin-bottom: 20px; background: rgba(255,255,255,0.1); padding: 15px; border-radius: 15px;">
                                <p style="color: #fff; font-size: 13px; margin-bottom: 10px;">Click the button below to send this password direct to Gmail:</p>
                                <a href="https://mail.google.com/mail/?view=cm&fs=1&to=<?php echo $emailPreview['to']; ?>&su=<?php echo urlencode($emailPreview['subject']); ?>&body=<?php echo urlencode(strip_tags(str_replace(['<br>', '<b>', '</b>'], ["\n", "", ""], $emailPreview['body']))); ?>" target="_blank" style="background: #ea4335; color: #fff; text-decoration: none; padding: 10px; border-radius: 30px; font-size: 14px; font-weight: 600; display: flex; align-items: center; justify-content: center; gap: 5px; transition: 0.3s;">
                                    <i class="bx bxl-gmail" style="font-size: 20px;"></i> Open in Gmail Compose
                                </a>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                    <?php if ($error): ?>
                        <div style="color: #fff; background: rgba(255, 0, 0, 0.3); padding: 15px; margin-bottom: 20px; border-radius: 15px; font-size: 14px; border: 1px solid rgba(255,255,255,0.2); backdrop-filter: blur(5px);">
                            <i class="bx bx-error-circle" style="font-size: 18px; margin-right: 5px; vertical-align: middle;"></i>
                            <?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                    <div class="input-box" style=" padding: 1.2px;">
                        <input type="email" class="input-field" placeholder="Enter your registered Email" name="e-mail" required>
                        <i class="bx bx-envelope"></i>
                    </div>
                    <div class="input-box" style=" padding: 1.2px;">
                        <input type="submit" class="submit" value="Retrieve Password">
                    </div>
                    <div class="top" style="margin-top: 15px;">
                        <span><a href="index.php"><i class="bx bx-arrow-back"></i> Back to Login</a></span>
                    </div>
                </div>
            </div>
        </form>
    </div>
</body>

</html>
