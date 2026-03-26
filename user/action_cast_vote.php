<?php
include("../database/connection.php");
include("../session/session_start.php");
include("../session/session_check.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_email = $_SESSION['username'];
    
    // Validate if they selected a radio button
    if (!isset($_POST['membershipRadios'])) {
        echo "<script>alert('Please select a candidate to vote.'); window.history.back();</script>";
        exit;
    }
    
    // '1' for Candidate 1, '2' for Candidate 2
    $voted_for = intval($_POST['membershipRadios']);
    
    // Check if the user has already voted
    $check_query = "SELECT id FROM votes WHERE user_email = '" . mysqli_real_escape_string($conn, $user_email) . "'";
    $result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($result) > 0) {
        // User already voted!
        echo "<script>alert('Error: You have already cast your vote!'); window.location.href='vote.php';</script>";
        exit;
    } else {
        // Insert vote
        $insert_query = "INSERT INTO votes (user_email, voted_for) VALUES ('" . mysqli_real_escape_string($conn, $user_email) . "', $voted_for)";
        if (mysqli_query($conn, $insert_query)) {
            echo "<script>alert('Your vote has been successfully cast!'); window.location.href='vote.php';</script>";
            exit;
        } else {
            echo "Error casting vote: " . mysqli_error($conn);
        }
    }
}
?>
