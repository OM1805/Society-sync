<?php
session_start();
session_destroy();

header("Location:../login/index.php"); // Redirect to login page
?>
