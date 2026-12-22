<?php
include("../database/connection.php");
include("../session/session_start.php");
include("../session/session_check.php");

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    
    $sql = "UPDATE visitors SET is_in_out = 'out' WHERE id = '$id'";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: Admin_visitor.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    header("Location: Admin_visitor.php");
    exit;
}
?>
