<?php
    error_reporting(0);
    if(isset($_COOKIE['username'])){
        session_start();
        $_SESSION['username']=$_COOKIE['username'];
        header('location:4.1.dashboard.php');
    }

    if(isset($_POST['btnLogin'])){
        $err=[];
        if(isset($_POST['username']) && !empty($_POST['username']) && trim($_POST['username']) ){
            $username=$_POST['username'];
        }else{
            $err['username']='Please enter username';
        }
        if(isset($_POST['password']) && !empty($_POST['password']) && trim($_POST['password']) ){
            $password=$_POST['password'];
            $encrypted_password=md5($password);
        }else{
            $err['password']='Please enter password';
        }

        if(count($err)==0){
            $connection = new mysqli('localhost','root','','preeti');
            $sql="SELECT username,password FROM user where username='$username' and password='$encrypted_password' ";
            $result = $connection->query($sql);
        }

        if($result->num_rows==1){
            $row = $result->fetch_assoc();
            session_start();
            $_SESSION['username']=$row['username'];

            if(isset($_POST['rem_me'])){
                setcookie('username',$row['username'],time()+7*24*60*60);
            }

            header('location:4.1.dashboard.php');
        }else{
            $err_msg="Credential doesnot match";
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
    <form action="" method="post" enctype="" >
        <fieldset>
            <h3>Login</h3>
            <?php if(isset($err_msg)) { ?>
                <p class="err_msg"><?php echo $err_msg ?></p>
            <?php } ?>
            <?php if(isset($_GET['err']) && $_GET['err']==1) { ?>
                <p class="err_msg">Please login to continue</p>
            <?php } ?>
            <div class="label-input">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" placeholder="Enter Username" value="<?php echo isset($username)?$username:'' ?>">
                <?php if(isset($err['username'])) { ?>
                    <span class="err_message">
                        <?php echo $err['username'] ?>
                    </span>
                <?php } ?>
            </div>
            <div class="label-input">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" placeholder="Enter Password" value="<?php echo isset($password)?$password:'' ?>">
                <?php if(isset($err['password'])) { ?>
                    <span class="err_message">
                        <?php echo $err['password'] ?>
                    </span>
                <?php } ?>
            </div>
            <div class="checkbox">
                <input type="checkbox" name="rem_me" id="rem_me">
                <label for="rem_me">Remember Me</label>
            </div>
            <div class="button">
                <button name="btnLogin">Login</button>
            </div>
        </fieldset>
    </form>
</body>
</html>