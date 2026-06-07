<?php
session_start();
if(!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
include 'db.php';

$id = $_POST['id'];
$name = $_POST['name'];
$message = $_POST['message'];
$status = $_POST['status'];

mysqli_query($conn, "UPDATE complaints SET name='$name', message='$message', status='$status' WHERE id=$id");
header("Location: view.php");
?>