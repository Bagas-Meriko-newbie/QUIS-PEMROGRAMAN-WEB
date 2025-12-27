<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("location:index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="dashboard">
    <h1>Selamat Datang, <?php echo $_SESSION['username']; ?> 👋</h1>
    <a href="logout.php" class="logout">Logout</a>
</div>
</body>
</html>
