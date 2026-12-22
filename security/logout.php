<?php
include("../session/session_start.php");

// Destroy the session
session_destroy();

// Redirect to security login
header("location: login.php");
exit();
?>
