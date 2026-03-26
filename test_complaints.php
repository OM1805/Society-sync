<?php
include 'database/connection.php';
$sql = "SELECT c.id, u.name, f.flat_number, f.block_number, c.description, c.status, c.created_at
        FROM complaints AS c
        JOIN user AS u ON c.user_id = u.id
        JOIN flats AS f ON c.flat_id = f.id";
$result = mysqli_query($conn, $sql);
if ($result) {
    echo "Success! Rows: " . mysqli_num_rows($result);
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
