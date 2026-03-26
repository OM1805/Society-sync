<?php
include("../database/connection.php");
include("../session/session_start.php");
include("../session/session_check.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Null coalesce and escape
    $title = isset($_POST['title']) ? mysqli_real_escape_string($conn, trim($_POST['title'])) : '';
    $description = isset($_POST['description']) ? mysqli_real_escape_string($conn, trim($_POST['description'])) : '';
    
    if (empty($title) || empty($description)) {
        echo "<script>alert('Please fill all the fields.'); window.history.back();</script>";
        exit;
    }

    $created_at = date("Y-m-d"); // current date

    // Fetch Admin Name
    $admin_email = isset($_SESSION['username']) ? mysqli_real_escape_string($conn, $_SESSION['username']) : '';
    $sql_admin = "SELECT name FROM user WHERE email = '$admin_email'";
    $result_admin = mysqli_query($conn, $sql_admin);
    $row_admin = mysqli_fetch_assoc($result_admin);
    $added_by = $row_admin ? mysqli_real_escape_string($conn, $row_admin['name']) : 'Admin';

    $sql = "INSERT INTO notices (title, description, created_at, added_by) VALUES ('$title', '$description', '$created_at', '$added_by')";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: Admin_notice.php");
        exit;
    } else {
        echo "Error saving notice: " . mysqli_error($conn);
    }
}
?>
