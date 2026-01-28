<?php
    session_start();
    session_destroy();
    setcookie('username',false,time()-7*24*60*60);
    header('location:4.1.login.php');
?>