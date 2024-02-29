<?php
include("../database/connection.php");
include("../session/session_start.php");
include("../session/session_check.php");
$id = $_GET['id']; // get the id from the URL

// Fetch the specific event details
$sql = "SELECT attachment FROM events WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($attachment);
$stmt->fetch();

// Set headers and output the PDF
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="downloaded.pdf"');
echo $attachment;
?>