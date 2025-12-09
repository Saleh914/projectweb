<?php
session_start();
include "connect.php";

if (!isset($_SESSION['user_email'])) {
    header("Location: signin.html");
    exit();
}

$email = $_SESSION['user_email'];
$sql = "SELECT * FROM users WHERE email='$email'";
$result = $conn->query($sql);
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Profile</title>
<style>
body { font-family: Arial; background: #c8d9ec; display: flex; justify-content: center; padding-top: 40px; }
.profile-box { background: white; width: 400px; padding: 30px; border-radius: 10px; text-align: center; }
.profile-box img { width: 120px; height: 120px; border-radius: 50%; margin-bottom: 20px; object-fit: cover; }
button { width: 45%; padding: 10px; border-radius: 5px; margin: 10px; border: none; cursor: pointer; }
.edit-btn { background: #007BFF; color: white; }
.delete-btn { background: #dc3545; color: white; }
</style>
</head>
<body>

<div class="profile-box">
    <img src="profile.jpg" alt="Profile Photo">
    <h2><?php echo $user['name']; ?></h2>
    <p><strong>Email:</strong> <?php echo $user['email']; ?></p>
    <p><strong>Phone:</strong> <?php echo $user['phone']; ?></p>

    <button class="edit-btn" onclick="window.location.href='edit.php';">Edit Info</button>
    <button class="delete-btn" onclick="window.location.href='delete.php';">Delete Account</button>
</div>

</body>
</html>


