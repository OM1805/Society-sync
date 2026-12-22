<?php
include("../database/connection.php");
include("../session/session_start.php");
include("../session/session_check.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_email = $_SESSION['username'];
    
    // Get user_id
    $user_query = "SELECT id FROM user WHERE email = '" . mysqli_real_escape_string($conn, $user_email) . "'";
    $user_result = mysqli_query($conn, $user_query);
    $user_row = mysqli_fetch_assoc($user_result);
    $user_id = $user_row['id'];
    
    // Validate if they selected a radio button
    if (!isset($_POST['membershipRadios'])) {
        echo "<script>alert('Please select a candidate to vote.'); window.history.back();</script>";
        exit;
    }
    
    // '1' for Candidate 1, '2' for Candidate 2
    $voted_for = intval($_POST['membershipRadios']);
    
    // Check if the user has already voted
    $check_query = "SELECT id FROM votes WHERE user_id = '$user_id'";
    $result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($result) > 0) {
        // User already voted!
        echo "<script>alert('Error: You have already cast your vote!'); window.location.href='vote.php';</script>";
        exit;
    } else {
        // Insert vote
        $insert_query = "INSERT INTO votes (user_id, voted_for) VALUES ('$user_id', $voted_for)";
        if (mysqli_query($conn, $insert_query)) {
            echo "<script>alert('Your vote has been successfully cast!'); window.location.href='vote.php';</script>";
            exit;
        } else {
            echo "Error casting vote: " . mysqli_error($conn);
        }
    }
}
?>
