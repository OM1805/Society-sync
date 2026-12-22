<?php
$conn = mysqli_connect("localhost", "root", "", "societysync");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "ALTER TABLE visitors MODIFY id INT(11) UNSIGNED NOT NULL AUTO_INCREMENT";
if (mysqli_query($conn, $sql)) {
    echo "Visitors table updated successfully with AUTO_INCREMENT.";
} else {
    echo "Error updating table: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
