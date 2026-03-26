<?php
include("../database/connection.php");
include("../session/session_start.php");
include("../session/session_check.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $bill_id = $_POST['bill_id'];
    $status = $_POST['status'];
    file_put_contents("debug_update.txt", "ID: $bill_id, Status: $status\n", FILE_APPEND);

    // Validate status
    if ($status !== 'paid' && $status !== 'unpaid') {
        echo json_encode(['success' => false, 'message' => 'Invalid status']);
        exit;
    }

    // Update the status in the database
    if ($status == 'paid') {
        // If the user already submitted a paid_date, keep it; otherwise use CURDATE()
        $sql = "UPDATE bills SET status = ?, paid_date = IFNULL(paid_date, CURDATE()) WHERE id = ?";
    } else {
        $sql = "UPDATE bills SET status = ?, paid_date = NULL, payment_method = NULL, paid_amount = NULL WHERE id = ?";
    }
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "si", $status, $bill_id);

    if (mysqli_stmt_execute($stmt)) {
        if (mysqli_stmt_affected_rows($stmt) >= 0) {
            echo json_encode(['success' => true, 'message' => 'Status updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'No rows updated. Check if bill ID exists.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update status']);
    }

    mysqli_stmt_close($stmt);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

mysqli_close($conn);
?>