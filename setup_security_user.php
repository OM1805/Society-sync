<?php
$conn = mysqli_connect("localhost", "root", "", "societysync");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// First, ensure the role column includes 'security' option
$alter_sql = "ALTER TABLE user MODIFY role enum('admin','user','security') COLLATE utf8_unicode_ci NOT NULL DEFAULT 'user'";
if (mysqli_query($conn, $alter_sql)) {
    echo "✓ Role column updated with 'security' option.<br>";
} else {
    // Check if it's just a duplicate key error (meaning it's already done)
    if (strpos(mysqli_error($conn), "Duplicate column name") !== false) {
        echo "✓ Role column already has 'security' option.<br>";
    } else {
        echo "Error updating role column: " . mysqli_error($conn) . "<br>";
    }
}

// Check if security user already exists
$check_sql = "SELECT id FROM user WHERE email='security@gmail.com'";
$check_result = mysqli_query($conn, $check_sql);

if (mysqli_num_rows($check_result) > 0) {
    // Update existing security user
    $update_sql = "UPDATE user SET password='123456', role='security' WHERE email='security@gmail.com'";
    if (mysqli_query($conn, $update_sql)) {
        echo "✓ Security user updated with email: security@gmail.com, password: 123456<br>";
    } else {
        echo "Error updating security user: " . mysqli_error($conn) . "<br>";
    }
} else {
    // Insert new security user
    $insert_sql = "INSERT INTO user (name, email, password, role) VALUES ('Security', 'security@gmail.com', '123456', 'security')";
    if (mysqli_query($conn, $insert_sql)) {
        $user_id = mysqli_insert_id($conn);
        echo "✓ Security user created successfully!<br>";
        echo "ID: " . $user_id . "<br>";
        echo "Name: Security<br>";
        echo "Email: security@gmail.com<br>";
        echo "Password: 123456<br>";
        echo "Role: security<br>";
    } else {
        echo "Error creating security user: " . mysqli_error($conn) . "<br>";
    }
}

// Display the current security user
echo "<br><strong>Current Security User:</strong><br>";
$display_sql = "SELECT id, name, email, role FROM user WHERE role='security' ORDER BY id";
$result = mysqli_query($conn, $display_sql);
if (mysqli_num_rows($result) > 0) {
    while ($user = mysqli_fetch_assoc($result)) {
        echo "ID: " . $user['id'] . " | Name: " . $user['name'] . " | Email: " . $user['email'] . " | Role: " . $user['role'] . "<br>";
    }
} else {
    echo "No security user found.<br>";
}

mysqli_close($conn);
?>
