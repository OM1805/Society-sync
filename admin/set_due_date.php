<?php
include("../database/connection.php");
include("../session/session_start.php");
include("../session/session_check.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $due_date = $_POST['due_date'];

    // Update due_date for all maintenance bills
    $sql = "UPDATE bills SET due_date = ? WHERE category = 'Maintenance'";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $due_date);

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(['success' => true, 'message' => 'Due dates updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update due dates']);
    }

    mysqli_stmt_close($stmt);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

mysqli_close($conn);
?>