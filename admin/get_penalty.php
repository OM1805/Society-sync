<?php
include("../database/connection.php");
include("../session/session_start.php");
include("../session/session_check.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $bill_id = $_POST['bill_id'];

    $sql = "SELECT paid_date, due_date FROM bills WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $bill_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);

    $penalty = false;
    if ($row && $row['paid_date'] && $row['due_date']) {
        if (strtotime($row['paid_date']) > strtotime($row['due_date'])) {
            $penalty = true;
        }
    }

    echo json_encode(['penalty' => $penalty]);

    mysqli_stmt_close($stmt);
} else {
    echo json_encode(['penalty' => false]);
}

mysqli_close($conn);
?>