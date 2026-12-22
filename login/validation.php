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
            $_SESSION['email'] = $email;
            $_SESSION['role'] = $user['role'];
            if ($user['role'] == 'admin') {
                header("location: ../admin/index.php");
            } else if ($user['role'] == 'user') {
                header("location: ../user/index.php");
            } else if ($user['role'] == 'security') {
                header("location: ../security/index.php");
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


}
