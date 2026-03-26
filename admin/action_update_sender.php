<?php
include("../database/connection.php");
include("../session/session_start.php");
include("../session/session_check.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sender_email = mysqli_real_escape_string($conn, $_POST['sender_email']);
    $sender_name = mysqli_real_escape_string($conn, $_POST['sender_name']);

    $sql = "UPDATE email_settings SET sender_email = '$sender_email', sender_name = '$sender_name' WHERE id = 1";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Email settings updated successfully!'); window.location.href='index.php';</script>";
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>
