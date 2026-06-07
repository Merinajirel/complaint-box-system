<!DOCTYPE html>
<html>
<head>
    <title>Submit Complaint</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="wrapper">
<div class="container-box">
    <h2>Submit Complaint</h2>
    <h2><p style="text-align:center; color: gray; font-size: 14px;">
    Please describe your issue clearly
</p></h2>
    <form method="POST" action="insert.php">
        <label>Name</label>
        <input type="text" name="name" placeholder="Your Name" required>
        <label>Complaint</label>
        <textarea name="message" placeholder="Your Complaint" required></textarea>
        <button type="submit">Submit</button>
    </form>
    <a href="view.php" class="view-btn">View Complaints</a>
</div>
</div>
</body>
</html>