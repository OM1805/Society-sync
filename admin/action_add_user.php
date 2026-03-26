<?php 
include("../database/connection.php");
include("../session/session_start.php");
include("../session/session_check.php");
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get data from form safely
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $flat_id = $_POST['flat_no'] ?? '';
    $role = 'user';
    $move_in_date = date('Y-m-d'); // Set move_in_date as today's date
    $move_out_date = '0000-00-00'; // Set move_out_date as '0000-00-00'
  
    // Check if any of the form values are not null
    if (!empty($name) && !empty($email) && !empty($password) && !empty($flat_id)) {
        // Write a SQL query to insert data into user table
        $sql = "INSERT INTO user (name, email, password, role) VALUES ('$name', '$email', '$password', '$role')";
  
        // Execute the query
        if ($conn->query($sql) === TRUE) {
            $last_id = $conn->insert_id;
            // Write a SQL query to insert data into allotments table
            $sql_allotment = "INSERT INTO allotments (user_id, flat_id, move_in_date, move_out_date) VALUES ('$last_id', '$flat_id', '$move_in_date', '$move_out_date')";
  
            // Execute the query
            if ($conn->query($sql_allotment) === TRUE) {
                // Redirect to user.php
                header("Location: User.php");
                exit;
            } else {
                echo "Error: " . $sql_allotment . "<br>" . $conn->error;
            }
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    } else {
        echo "Please fill all the fields.";
    }
}
?>