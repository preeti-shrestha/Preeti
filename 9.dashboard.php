<?php
session_start();
if(!isset($_SESSION['username'])){
    header('location:9.login.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>
    <h1>Dashboard Page</h1>
    <p>Welcome <?php echo $_SESSION['username'] ?> User</p>
    <a href="9.logout.php">Logout</a>
</body>
</html>
