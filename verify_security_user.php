<?php
$conn = mysqli_connect('localhost', 'root', '', 'societysync');
if ($conn) {
    // Update the security user name
    $update = "UPDATE user SET name='Security' WHERE email='security@gmail.com'";
    if (mysqli_query($conn, $update)) {
        echo 'Security user name updated to: Security' . PHP_EOL;
    }
    
    // Verify the current security user
    $check = "SELECT id, name, email, password, role FROM user WHERE email='security@gmail.com'";
    $result = mysqli_query($conn, $check);
    $user = mysqli_fetch_assoc($result);
    echo 'Current Security User Configuration:' . PHP_EOL;
    echo 'ID: ' . $user['id'] . PHP_EOL;
    echo 'Name: ' . $user['name'] . PHP_EOL;
    echo 'Email: ' . $user['email'] . PHP_EOL;
    echo 'Password: ' . $user['password'] . PHP_EOL;
    echo 'Role: ' . $user['role'] . PHP_EOL;
    mysqli_close($conn);
}
?>
