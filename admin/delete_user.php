<?php
include("../database/connection.php");
include("../session/session_start.php");
include("../session/session_check.php");

if (isset($_POST['delete'])) {
    $user_id = $_POST['user_id'];
    // SQL query to delete user
    $sql = "DELETE FROM admin WHERE admin_id = $user_id";
    $result = $conn->query($sql);
    // Execute the query
    if ($conn->query($sql) === TRUE) {
        header("Location: ../admin/user.php");
    } else {
        echo "Error deleting user: " . $conn->error;
    }

    $conn->close();
}

?>


