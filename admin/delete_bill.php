<?php
include("../database/connection.php");
include("../session/session_start.php");
include("../session/session_check.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $bill_id = $_POST['bill_id'];

    // Delete the bill
    $sql = "DELETE FROM bills WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $bill_id);

    file_put_contents("debug_delete.txt", "Delete Attempt - ID: $bill_id\n", FILE_APPEND);
    
    if (mysqli_stmt_execute($stmt)) {
        if (mysqli_stmt_affected_rows($stmt) > 0) {
            echo json_encode(['success' => true, 'message' => 'Bill deleted successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'No bill found with that ID or already deleted.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete bill']);
    }

    mysqli_stmt_close($stmt);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

mysqli_close($conn);
?>