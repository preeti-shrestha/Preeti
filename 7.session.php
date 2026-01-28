<?php
//session start method to start session
session_start();
// echo session_id();
//store data into session
$_SESSION['college'] = 'Padmakanya Multiple Campus';
//access session
echo $_SESSION['college'];
//remove session
session_destroy();
//remove single data from sesion
unset($_SESSION['college']);

//store data into cookie
setcookie('name','Basanta Chapagain',time()+4*24*60*60);
//access cookie
echo $_COOKIE['name'];
//remove cookie
setcookie('name',null,time()-1);
?>