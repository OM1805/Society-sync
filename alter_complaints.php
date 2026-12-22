<?php
include("database/connection.php");

$sql = "ALTER TABLE complaints MODIFY id INT(11) UNSIGNED NOT NULL AUTO_INCREMENT";
if (mysqli_query($conn, $sql)) {
    echo "Table altered successfully.";
} else {
    echo "Error altering table: " . mysqli_error($conn);
}
?>