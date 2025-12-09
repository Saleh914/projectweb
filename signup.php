<?php
include "connect.php";
session_start();

$name = $_POST['name'];
$email = $_POST['email'];
$pass = $_POST['pass'];
$phone = $_POST['phoneNo'];

$sql = "INSERT INTO users (name,email,password,phone) 
        VALUES ('$name','$email','$pass','$phone')";

if ($conn->query($sql)) {
    $_SESSION['user_email'] = $email;
    header("Location: choose.html");
    exit();
} else {
    echo $conn->error;
}
?>
