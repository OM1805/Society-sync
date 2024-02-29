<?php
include("../database/connection.php");
include("../session/session_start.php");
include("../session/session_check.php");

$sql = "DELETE FROM complaints WHERE status = 'resolved' AND created_at < DATE_SUB(NOW(), INTERVAL 2 MONTH)";
if ($conn->query($sql) === TRUE) {
    echo "Old complaints deleted successfully";
} else {
    echo "Error deleting old complaints: " . $conn->error;
}
?>