<?php
include("../database/connection.php");
include("../session/session_start.php");
include("../session/session_check.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $candidate1 = $_POST['Candidate-1'] ?? '';
    $candidate2 = $_POST['Candidate-2'] ?? '';
    
    // Sanitize inputs
    $c1 = mysqli_real_escape_string($conn, $candidate1);
    $c2 = mysqli_real_escape_string($conn, $candidate2);
    
    if (empty($c1) && empty($c2)) {
        echo "Please fill at least one candidate name.";
        exit();
    }
    
    $sql = "UPDATE voting_poll SET candidate_1 = '$c1', candidate_2 = '$c2' WHERE id = 1";
    if (mysqli_query($conn, $sql)) {
        header("Location: Admin_vote.php");
        exit();
    } else {
        echo "Error saving candidates: " . mysqli_error($conn);
    }
} else {
    header("Location: add_vote.php");
}
?>
