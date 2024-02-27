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

        // Check if the email is already registered
        $check_sql = "SELECT * FROM user WHERE email = '$email'";
        $check_query = mysqli_query($conn, $check_sql);

        if (mysqli_num_rows($check_query) > 0) {
            // Email already registered
            echo "E-mail already registered. You can login directly";
        } else {
            // Email not registered, proceed with registration
            $sql = "INSERT INTO user (name, email, password, flat_no) VALUES ('$name', '$email', '$password', '$flatno')";
            $run_query = mysqli_query($conn, $sql);

            if ($run_query) {
                header("location: ../admin/index.php");
            } else {
                echo "Registration failed.";
            }
        }
        break;
}
