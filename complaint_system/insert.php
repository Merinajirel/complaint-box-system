<?php
include 'db.php';
$name = $_POST['name'];
$message = $_POST['message'];
$sql = "INSERT INTO complaints (name, message, status) VALUES ('$name','$message','Pending')";
mysqli_query($conn, $sql);
header("Location: view.php");
?>