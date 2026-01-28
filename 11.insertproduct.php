<?php
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    try{
        require_once '11.connection.php';
        $sql = "insert into tbl_products(name,price,quantity) values 
        ('$name',$price,$quantity)";
        $connection->query($sql);
        echo "Product created successfully";
    }catch(Exception $ex){
        die('Error: ' . $ex->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Product</title>
</head>
<body>
    <h1>Insert Product</h1>
    <?php require_once '11.menu.php'; ?>

    <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post">
        <label for="name">Name</label>
        <input type="text" name="name" placeholder="Enter name" />
        <br>
        <label for="price">Price</label>
        <input type="text" name="price" placeholder="Enter price" />
        <br>
        <label for="quantity">Quantity</label>
        <input type="text" name="quantity" placeholder="Enter quantity" />
        <br>
        <input type="submit" name="btnSave" value="Save Product" />
    </form>
</body>
</html>
