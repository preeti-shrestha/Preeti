<?php
error_reporting(0);
try{
    $connection = new mysqli('localhost','root','','db_pkmc_2078_sl'); // object oriented
    $sql = "insert into tbl_products(name,price,quantity) values 
    ('Computer',45000,78),('Pencil',5,456)";
    $connection->query($sql);
    echo "Product created successfully";
}catch(Exception $ex){
    die('Error: ' . $ex->getMessage());
}


?>
