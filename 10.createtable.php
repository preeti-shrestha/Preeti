<?php
error_reporting(0);
try{
    
    $connection = new mysqli('localhost','root','','db_pkmc_2078_sl'); // object oriented
    $sql = "CREATE table if not exists tbl_products(
            id int not null auto_increment primary key,
            name varchar(50) not null,
            price decimal not null,
            quantity int not null
    )";
    $connection->query($sql);
    echo "Table created successfully";
}catch(Exception $ex){
    die('Error: ' . $ex->getMessage());
}


?>