<?php 
include("../database/connection.php");
include("../session/session_start.php");
include("../session/session_check.php");

if (isset($_POST['delete'])) {
    $user_id = $_POST['user_id'];
    
    // Delete dependent vote records first to satisfy foreign key constraints
    $sql_votes = "DELETE FROM votes WHERE user_id = $user_id";
    $conn->query($sql_votes);
    
    // SQL query to delete user
    $sql_user = "DELETE FROM user WHERE id = $user_id";
    
    // Execute the query
    if ($conn->query($sql_user) === TRUE) {
        // SQL query to delete allotment
        $sql_allotment = "DELETE FROM allotments WHERE user_id = $user_id";
        
        // Execute the query
        if ($conn->query($sql_allotment) === TRUE) {
            // Refresh the page
            header("Refresh:0");
        } else {
            echo "Error deleting allotment: " . $conn->error;
        }
    } else {
        echo "Error deleting user: " . $conn->error;
    }
}
?>