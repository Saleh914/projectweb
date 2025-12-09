<?php
session_start();
include "connect.php";

if (!isset($_SESSION['user_email'])) {
    header("Location: signin.html");
    exit();
}

$email = $_SESSION['user_email'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $pass = $_POST['pass'];
    $phone = $_POST['phone'];

    $sql = "UPDATE users SET name='$name', password='$pass', phone='$phone' WHERE email='$email'";
    if ($conn->query($sql)) {
        header("Location: profile.php");
        exit();
    } else {
        echo $conn->error;
    }
}

$sql = "SELECT * FROM users WHERE email='$email'";
$result = $conn->query($sql);
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Profile</title>
</head>
<body>
<h2>Edit Your Profile</h2>
<form action="" method="post">
    Name: <input type="text" name="name" value="<?php echo $user['name']; ?>"><br><br>
    Password: <input type="text" name="pass" value="<?php echo $user['password']; ?>"><br><br>
    Phone: <input type="text" name="phone" value="<?php echo $user['phone']; ?>"><br><br>
    <input type="submit" value="Update Profile">
</form>
</body>
</html>



