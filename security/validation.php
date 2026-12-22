<?php
include("../database/connection.php");
include("../session/session_start.php");

$action = isset($_POST['action']) ? $_POST['action'] : '';

if ($action === 'login') {
    $email = isset($_POST['e-mail']) ? mysqli_real_escape_string($conn, $_POST['e-mail']) : '';
    $password = isset($_POST['password']) ? mysqli_real_escape_string($conn, $_POST['password']) : '';

    if (empty($email) || empty($password)) {
        $_SESSION['login_error'] = "Email and password are required.";
        header("location: login.php");
        exit();
    }

    $select_user = "SELECT * FROM user WHERE email='$email' AND password='$password' AND role='security'";
    $run_query_user = mysqli_query($conn, $select_user);

    if ($run_query_user && mysqli_num_rows($run_query_user) > 0) {
        $user = mysqli_fetch_assoc($run_query_user);
        $_SESSION['username'] = $email;
        $_SESSION['userid'] = $user['id'];
        $_SESSION['email'] = $email;
        $_SESSION['role'] = 'security';
        header("location: index.php");
        exit();
    } else {
        $_SESSION['login_error'] = "Invalid email, password, or unauthorized access.";
        header("location: login.php");
        exit();
    }
}
