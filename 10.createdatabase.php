<pre>
<?php
/*$connection = mysqli_connect('localhost','root',''); // procedural
print_r($connection);*/
error_reporting(0);
try{
    $connection = new mysqli('localhost','root',''); // object oriented
    $sql = "CREATE DATABASE if not exists db_pkmc_2078_sl";
    // mysqli_query($connection,$sql); => proce
    $connection->query($sql);
    echo "Database created successfully";
}catch(Exception $ex){
    die('Error: ' . $ex->getMessage());
}


?>
