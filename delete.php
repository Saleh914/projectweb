<?php
session_start();
include "connect.php";

if (!isset($_SESSION['user_email'])) {
    header("Location: signin.html");
    exit();
}

$email = $_SESSION['user_email'];
$sql = "DELETE FROM users WHERE email='$email'";
if ($conn->query($sql)) {
    session_destroy();
    header("Location: signin.html");
    exit();
} else {
    echo $conn->error;
}
?>
