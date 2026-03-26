<?php 
include("../database/connection.php");
include("../session/session_start.php");
include("../session/session_check.php");

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    if ($id > 0) {
        $sql = "DELETE FROM servants WHERE id = $id";
        if ($conn->query($sql) === TRUE) {
            header("Location: Admin_servent.php");
            exit;
        } else {
            echo "Error deleting servant: " . $conn->error;
        }
    } else {
        echo "Invalid servant ID.";
    }
} else {
    header("Location: Admin_servent.php");
    exit;
}
?>
