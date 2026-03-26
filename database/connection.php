<?php
$host = "127.0.0.1";
$user = "root";
$password = ""; // IMPORTANT: keep this empty string
$database = "society sync";

$conn = mysqli_connect($host, $user, $password, $database, 3307);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>