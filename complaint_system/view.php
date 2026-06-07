<?php
session_start();
if(!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
include 'db.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Complaints</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <span>Complaint System</span>
    <a href="logout.php">Logout</a>
</div>

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Complaint</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM complaints");
while($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['name']}</td>
        <td>{$row['message']}</td>
        <td>{$row['status']}</td>
        <td>
            <a href='edit.php?id={$row['id']}' class='btn edit'>Edit</a>
            <a href='delete.php?id={$row['id']}' class='btn delete' onclick='return confirm(\"Delete this?\")'>Delete</a>
        </td>
    </tr>";
}
?>
</table>
</body>
</html>