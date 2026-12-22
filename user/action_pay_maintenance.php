<?php
include("../database/connection.php");
include("../session/session_start.php");
include("../session/session_check.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userid = $_SESSION['userid'];
    $bill_id = mysqli_real_escape_string($conn, $_POST['bill_id']);
    $paid_amount = mysqli_real_escape_string($conn, $_POST['paid_amount']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
    $paid_date = mysqli_real_escape_string($conn, $_POST['paid_date']);
    $month = isset($_POST['month']) ? mysqli_real_escape_string($conn, $_POST['month']) : date('F Y');

    if (!empty($bill_id)) {
        // Update existing bill
        $sql = "UPDATE bills 
                SET paid_amount = '$paid_amount', 
                    payment_method = '$payment_method', 
                    paid_date = '$paid_date',
                    status = 'paid' 
                WHERE id = '$bill_id'";
    } else {
        // Find flat_id if user has an allotment
        $flat_id = "NULL";
        $a_query = "SELECT flat_id FROM allotments WHERE user_id = '$userid' LIMIT 1";
        $a_res = mysqli_query($conn, $a_query);
        if ($a_res && $a_row = mysqli_fetch_assoc($a_res)) {
            $flat_id = "'" . $a_row['flat_id'] . "'";
        }

        if ($flat_id == "NULL") {
            echo "<script>alert('No flat allotted to your account. Cannot submit payment.'); window.location.href='Maintainence.php';</script>";
            exit;
        }

        // Create new bill entry
        $sql = "INSERT INTO bills (flat_id, bill_title, amount, month, paid_date, payment_method, paid_amount, status, category) 
                VALUES ($flat_id, 'Maintenance (Manual)', '$paid_amount', '$month', '$paid_date', '$payment_method', '$paid_amount', 'unpaid', 'Maintenance')";
    }

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Payment submitted successfully. It will be marked as Paid once verified by the administrator.'); window.location.href='Maintainence.php';</script>";
    } else {
        echo "<script>alert('Error submitting payment: " . mysqli_error($conn) . "'); window.location.href='Maintainence.php';</script>";
    }
}
 else {
    header("location: Maintainence.php");
}
?>
