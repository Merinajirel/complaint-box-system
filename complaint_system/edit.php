<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}
include 'db.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM complaints WHERE id=$id");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Complaint</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wrapper">
<div class="container-box">
    <h2>Edit Complaint</h2>
    <form method="POST" action="update.php">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
        <input type="text" name="name" value="<?php echo $row['name']; ?>" required>
        <textarea name="message" required><?php echo $row['message']; ?></textarea>
        <select name="status">
            <option <?php if($row['status']=='Pending') echo 'selected'; ?>>Pending</option>
            <option <?php if($row['status']=='Resolved') echo 'selected'; ?>>Resolved</option>
        </select>
        <button type="submit">Update</button>
    </form>
    </div>
</div>

</body>
</html>