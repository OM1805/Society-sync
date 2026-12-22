<?php
$conn = mysqli_connect("localhost", "root", "", "societysync");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// First, alter the role column to include 'security' option
$alter_sql = "ALTER TABLE user MODIFY role enum('admin','user','security') COLLATE utf8_unicode_ci NOT NULL";
if (mysqli_query($conn, $alter_sql)) {
    echo "Role column updated with 'security' option.<br>";
} else {
    echo "Error updating role column: " . mysqli_error($conn) . "<br>";
}

// Now update user 31 to have security role
$update_sql = "UPDATE user SET role='security' WHERE id=31";
if (mysqli_query($conn, $update_sql)) {
    echo "User 31 (Pranjal Patel) has been assigned the 'security' role.<br>";
    
    // Display the updated user
    $check_sql = "SELECT id, name, email, role FROM user WHERE id=31";
    $result = mysqli_query($conn, $check_sql);
    $user = mysqli_fetch_assoc($result);
    echo "<br>Updated User:<br>";
    echo "ID: " . $user['id'] . "<br>";
    echo "Name: " . $user['name'] . "<br>";
    echo "Email: " . $user['email'] . "<br>";
    echo "Role: " . $user['role'] . "<br>";
} else {
    echo "Error updating user: " . mysqli_error($conn) . "<br>";
}

mysqli_close($conn);
?>
