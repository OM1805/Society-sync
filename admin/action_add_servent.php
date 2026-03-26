<?php 
include("../database/connection.php");
include("../session/session_start.php");
include("../session/session_check.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get data from form
    $name = isset($_POST['name']) ? $_POST['name'] : '';
    $age = isset($_POST['Age']) ? $_POST['Age'] : '';
    $amount = isset($_POST['Amount']) ? $_POST['Amount'] : '';
    $address = isset($_POST['Address']) ? $_POST['Address'] : '';
    $contact = isset($_POST['contact']) ? $_POST['contact'] : '';

    // Check if required fields are filled
    if (!empty($name) && !empty($age) && !empty($amount) && !empty($address) && !empty($contact)) {
        // Write a SQL query to insert data into servants table
        $sql = "INSERT INTO servants (name, age, amount, address, contact) VALUES ('$name', '$age', '$amount', '$address', '$contact')";

        // Execute the query
        if ($conn->query($sql) === TRUE) {
            // Redirect to servant list page
            header("Location: Admin_servent.php");
            exit;
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    } else {
        echo "Please fill all the fields.";
    }
}
?>
