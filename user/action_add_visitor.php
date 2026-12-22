<?php
include("../database/connection.php");
include("../session/session_start.php");
include("../session/session_check.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $flat_id = !empty($_POST['flat_id']) ? mysqli_real_escape_string($conn, $_POST['flat_id']) : 'NULL';
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $person_to_meet = mysqli_real_escape_string($conn, $_POST['person_to_meet']);
    $reason = mysqli_real_escape_string($conn, $_POST['reason']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    $time = mysqli_real_escape_string($conn, $_POST['time']);

    $in_datetime = $date . " " . $time;

    // Use NULL for flat_id if it's 0 or empty for the SQL query
    $flat_val = ($flat_id == 'NULL' || $flat_id == '0') ? "NULL" : "'$flat_id'";

    $id_result = mysqli_query($conn, "SELECT COALESCE(MAX(id), 0) + 1 AS next_id FROM visitors");
    $visitor_id = 1;
    if ($id_result && $next = mysqli_fetch_assoc($id_result)) {
        $visitor_id = intval($next['next_id']);
    }

    $sql = "INSERT INTO visitors (id, flat_id, name, phone, address, person_to_meet, reason, in_datetime, is_in_out) 
            VALUES ($visitor_id, $flat_val, '$name', '$phone', '$address', '$person_to_meet', '$reason', '$in_datetime', 'in')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Visitor added successfully.'); window.location.href='visitors.php';</script>";
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
