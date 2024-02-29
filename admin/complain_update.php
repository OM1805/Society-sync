<?php
include("../database/connection.php");
include("../session/session_start.php");
include("../session/session_check.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $status = $_POST['status'];

    $sql = "UPDATE complaints SET status = '$status' WHERE id = $id";
    if ($conn->query($sql) === TRUE) {
        header("Location: Admin_complain.php");
        exit;
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>