<?php
session_start();
include "connect.php";

$email = $_POST["email"];
$pass = $_POST["pass"];

$sql = "SELECT * FROM users WHERE email='$email' AND password='$pass'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $_SESSION['user_email'] = $email;
    header("Location: profile.php");
    exit();
} else {
    echo "Wrong email or password!";
}
?>
