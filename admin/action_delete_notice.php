<?php 
include("../database/connection.php");
include("../session/session_start.php");
include("../session/session_check.php");

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    if ($id > 0) {
        $sql = "DELETE FROM notices WHERE id = $id";
        if ($conn->query($sql) === TRUE) {
            header("Location: Admin_notice.php");
            exit;
        } else {
            echo "Error deleting notice: " . $conn->error;
        }
    } else {
        echo "Invalid notice ID.";
    }
} else {
    header("Location: Admin_notice.php");
    exit;
}
?>