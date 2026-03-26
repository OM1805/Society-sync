<?php
include("..\database\connection.php");
include("..\session\session_start.php");

$action = isset($_POST['action']) ? $_POST['action'] : '';

switch ($action) {
    case 'login':
        $email = $_POST['e-mail'];
        $password = $_POST['password'];

        $select_user = "SELECT * FROM user WHERE email='$email' AND password='$password'";
        $run_query_user = mysqli_query($conn, $select_user);

        if ($run_query_user && mysqli_num_rows($run_query_user) > 0) {
            $user = mysqli_fetch_assoc($run_query_user);
            $_SESSION['username'] = $email;
            $_SESSION['userid'] = $user['id']; // Set user ID in session
            if ($user['role'] == 'admin') {
                header("location: ../admin/index.php");
            } else if ($user['role'] == 'user') {
                header("location: ../user/index.php");
            }
            exit();
        } else {
            $_SESSION['login_error'] = "Invalid email or password.";
            header("location:index.php");
            exit();
        }
        break;
    case 'register':
        $name = $_POST['Reg_name'];
        $email = $_POST['e-mail'];
        $password = $_POST['password'];
        $flatno = $_POST['Reg_flatno'];

        if (empty($name) || empty($email) || empty($password) || empty($flatno)) {
            echo "All fields are required.";
            break;
        }

        // Check if the email is already registered
        $check_sql = "SELECT * FROM user WHERE email = '$email'";
        $check_query = mysqli_query($conn, $check_sql);

        if (mysqli_num_rows($check_query) > 0) {
            // Email already registered
            echo "E-mail already registered. You can login directly";
        } else {
            $flat_id = null;
            $flat_valid = true;

            if (!empty($flatno)) {
                // Check if flat exists
                $flat_sql = "SELECT id FROM flats WHERE flat_number = '$flatno'";
                $flat_query = mysqli_query($conn, $flat_sql);
                if (mysqli_num_rows($flat_query) == 0) {
                    echo "Invalid flat number.";
                    $flat_valid = false;
                } else {
                    $flat = mysqli_fetch_assoc($flat_query);
                    $flat_id = $flat['id'];

                    // Check if flat is already allotted
                    $allot_check_sql = "SELECT * FROM allotments WHERE flat_id = '$flat_id' AND move_out_date IS NULL";
                    $allot_check_query = mysqli_query($conn, $allot_check_sql);
                    if (mysqli_num_rows($allot_check_query) > 0) {
                        echo "Flat is already allotted to another user.";
                        $flat_valid = false;
                    }
                }
            }

            if ($flat_valid) {
                $sql = "INSERT INTO user (name, email, password, role) VALUES ('$name', '$email', '$password', 'user')";
                $run_query = mysqli_query($conn, $sql);

                if ($run_query) {
                    $user_id = mysqli_insert_id($conn);
                    $_SESSION['userid'] = $user_id; // Set user ID in session
                    $_SESSION['username'] = $email;

                    if ($flat_id) {
                        $move_in_date = date('Y-m-d');
                        $allotment_sql = "INSERT INTO allotments (user_id, flat_id, move_in_date) VALUES ('$user_id', '$flat_id', '$move_in_date')";
                        mysqli_query($conn, $allotment_sql);
                    }
                    
                    header("location: ../user/index.php");
                } else {
                    echo "Registration failed: " . mysqli_error($conn);
                }
            }
        }
        break;
    case 'forgot_password':
        $email = $_POST['e-mail'];
        $check_sql = "SELECT * FROM user WHERE email = '$email'";
        $check_query = mysqli_query($conn, $check_sql);

        if (mysqli_num_rows($check_query) > 0) {
            $user_data = mysqli_fetch_assoc($check_query);
            $user_password = $user_data['password'];
            $user_name = $user_data['name'];

            // Fetch Email Settings
            require_once(__DIR__ . "/../database/mail_config.php");
            
            $settings_query = "SELECT * FROM email_settings LIMIT 1";
            $settings_result = mysqli_query($conn, $settings_query);
            $db_settings = mysqli_fetch_assoc($settings_result);
            
            // Use config file constants as primary source
            $api_key = (defined('RESEND_API_KEY') && RESEND_API_KEY !== 're_...') ? RESEND_API_KEY : ($db_settings['resend_api_key'] ?? '');
            
            // For SENDER_EMAIL, use DB if config is default or onboarding
            $sender_email = (defined('SENDER_EMAIL') && !in_array(SENDER_EMAIL, ['onboarding@resend.dev', 'REPLACE_WITH_VERIFIED_EMAIL'])) ? SENDER_EMAIL : ($db_settings['sender_email'] ?? 'onboarding@resend.dev');
            $sender_name = defined('SENDER_NAME') ? SENDER_NAME : ($db_settings['sender_name'] ?? 'Society Sync Support');

            // Real Email API Integration (Resend)
            require_once("../database/resend_mailer.php");

            $mailer = new ResendMailer($api_key, $sender_email, $sender_name);
            $subject = "Your Society Sync Password";
            $message_body = "<h3>Hello $user_name,</h3>
                            <p>You recently requested your password for Society Sync.</p>
                            <p>Your password is: <b>$user_password</b></p>
                            <p>Please keep it secure.</p>
                            <br>
                            <p>Regards,<br>Society Sync Team</p>";
            
            $result = $mailer->send($email, $subject, $message_body);
            
            if ($result === true) {
                $_SESSION['reset_message'] = "Your password has been successfully sent to $email.";
            } else {
                // If API fails or is unconfigured
                $key_info = empty($api_key) ? "Key is missing in database and mail_config.php" : "Current key starts with: '<b>" . substr($api_key, 0, 4) . "</b>'";
                if (empty($api_key) || strpos($result, '401') !== false || strpos($result, 'unauthorized') !== false || strpos($result, 'not found') !== false) {
                    $_SESSION['reset_error'] = "<b>Resend Setup Required:</b> $key_info. Please update <b>database/mail_config.php</b> with your actual Resend API key.";
                } else {
                    $_SESSION['reset_error'] = "Email API Error: " . $result;
                }
                
                $_SESSION['reset_email_preview'] = [
                    'to' => $email,
                    'subject' => $subject,
                    'body' => $message_body
                ];
                $_SESSION['reset_message'] = "Found password!";
            }
        } else {
            $_SESSION['reset_error'] = "No account found with that email address.";
        }
        header("location: forgot_password.php");
        exit();
        break;
    case 'reset_password':
        $token = $_POST['token'];
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];

        if ($password !== $confirm_password) {
            $_SESSION['reset_error'] = "Passwords do not match.";
            header("location: reset_password.php?token=$token");
            exit();
        }

        // Verify token again
        $sql = "SELECT * FROM user WHERE reset_token = '$token' AND token_expiry > NOW()";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            $update_sql = "UPDATE user SET password = '$password', reset_token = NULL, token_expiry = NULL WHERE reset_token = '$token'";
            if (mysqli_query($conn, $update_sql)) {
                $_SESSION['login_error'] = "Password updated successfully. Please login.";
                header("location: index.php");
                exit();
            } else {
                $_SESSION['reset_error'] = "Failed to update password.";
                header("location: reset_password.php?token=$token");
                exit();
            }
        } else {
            $_SESSION['reset_error'] = "Invalid or expired token.";
            header("location: forgot_password.php");
            exit();
        }
        break;
}
