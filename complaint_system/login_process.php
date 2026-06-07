<?php
session_start();
include 'db.php';

$username = $_POST['username'];
$password = $_POST['password'];

$result = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");

if (mysqli_num_rows($result) > 0) {
    $_SESSION['login'] = true;
    $_SESSION['username'] = $username;
    header("Location: view.php");
    exit;
} else {
    echo "Invalid login!";
}
?>