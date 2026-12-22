<?php
include("../database/connection.php");
include("../session/session_start.php");
include("../session/session_check.php");

$userid = isset($_SESSION['userid']) ? $_SESSION['userid'] : 0;
$email = isset($_SESSION['email']) ? $_SESSION['email'] : (isset($_SESSION['username']) ? $_SESSION['username'] : '');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$decision = isset($_GET['decision']) ? $_GET['decision'] : '';

$message = 'Invalid visitor action.';

if ($id > 0 && in_array($decision, ['approved', 'rejected'])) {
    $user_query = "SELECT u.id, a.flat_id FROM user u LEFT JOIN allotments a ON u.id = a.user_id WHERE u.id = '$userid' OR u.email = '$email' OR u.name = '$email' LIMIT 1";
    $user_result = mysqli_query($conn, $user_query);

    if ($user_result && mysqli_num_rows($user_result) > 0) {
        $user_row = mysqli_fetch_assoc($user_result);
        $flat_id = $user_row['flat_id'];

        if ($flat_id) {
            $new_status = ($decision === 'approved') ? 'in' : 'out';
            $new_remark = ($decision === 'approved') ? 'approved' : 'rejected';
            $sql = "UPDATE visitors SET is_in_out = '$new_status', out_remark = '$new_remark' WHERE id = $id AND flat_id = '$flat_id'";

            if (mysqli_query($conn, $sql)) {
                $message = ($decision === 'approved') ? 'Visitor allowed successfully.' : 'Visitor denied successfully.';
            } else {
                $message = 'Unable to update visitor status.';
            }
        } else {
            $message = 'You do not have an assigned flat to manage visitor requests.';
        }
    } else {
        $message = 'User not found.';
    }
}

header('Location: visitors.php?message=' . urlencode($message));
exit;
