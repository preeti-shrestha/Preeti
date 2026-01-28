<?php
if(isset($_COOKIE['username'])){
    session_start();
    $_SESSION['username'] = $_COOKIE['username'];
    header('location:9.dashboard.php');
}
$username = $password  = '';
if(isset($_POST['btnLogin'])){
    $err = [];
    if(isset($_POST['username']) && !empty($_POST['username']) && trim($_POST['username'])){
        $username = trim($_POST['username']);
    } else {
        $err['username'] = 'Enter username';
    }
    if(isset($_POST['password']) && !empty($_POST['password'])){
        $password = $_POST['password'];
    } else {
        $err['password'] = 'Enter password';
    }
    //if error not occured
    if(count($err) == 0){
        //check valid username and password
        if($username == 'pkmc' && $password == 'pkmc123'){
            session_start();
            $_SESSION['username'] = $username;
            //check remember me
            if(isset($_POST['remember'])){
                setcookie('username',$username,time()+7*24*60*60);
            }
            header('location:9.dashboard.php');
        }else {
            echo 'Login failed';
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h1>Login Form</h1>
    <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post">
        <label for="username">Username</label>
        <input type="text" name="username" id="username" 
        placeholder="Enter username" value="<?php echo $username ?>">
        <?php echo isset($err['username'])?$err['username']:''; ?>
        <br />
        <label for="password">Password</label>
        <input type="text" name="password" id="password" 
        placeholder="Enter password">
        <?php echo isset($err['password'])?$err['password']:''; ?>
        <br />
        <input type="checkbox" name="remember" value="remember" />Remember me for 7 days
        <br />
        <input type="submit" name="btnLogin" value="Login" />
    </form>
</body>
</html>
