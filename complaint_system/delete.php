<?php
session_start();
if(!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
include 'db.php';
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM complaints WHERE id=$id");
header("Location: view.php");
?>
