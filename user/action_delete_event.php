<?php
include("../database/connection.php");
include("../session/session_start.php");
include("../session/session_check.php");

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: events.php");
    exit;
}

$event_id = intval($_GET['id']);
$userid = isset($_SESSION['userid']) ? intval($_SESSION['userid']) : 0;

if ($userid <= 0) {
    header("Location: events.php");
    exit;
}

// Ensure the user can only delete events for their own flat
$user_query = "SELECT a.flat_id FROM allotments a WHERE a.user_id = '$userid' LIMIT 1";
$user_result = mysqli_query($conn, $user_query);
$user_row = mysqli_fetch_assoc($user_result);
$flat_id = $user_row ? intval($user_row['flat_id']) : 0;

if ($flat_id <= 0) {
    header("Location: events.php");
    exit;
}

$delete_sql = "DELETE FROM events WHERE id = $event_id AND flat_id = $flat_id";
if (mysqli_query($conn, $delete_sql)) {
    header("Location: events.php");
    exit;
} else {
    echo "Error deleting event: " . mysqli_error($conn);
}
?>