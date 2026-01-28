<?php
    session_start();
    if(!isset($_SESSION['username'])){
        header('location:4.1.login.php?err=1');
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
    <h1>THIS IS DASHBOARD</h1>
    <p><a href="4.1.logout.php">Logout</a></p>
</body>
</html>