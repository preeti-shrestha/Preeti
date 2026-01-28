<?php
error_reporting(0);
try{
    require_once '11.connection.php';
    $sql = "select * from tbl_products  order by price desc";
    $result = $connection->query($sql);
    $products = [];
    if ($result->num_rows > 0) { // mysqli_num_rows()
        while ($record = $result->fetch_assoc()) { // mysqli_fetch_assoc()
            array_push($products,$record);
        }
    } else {
        echo 'Data not found';
    }
    // print_r($products);
}catch(Exception $ex){
    die('Error: ' . $ex->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List of products</title>
</head>
<body>
    <h1>List of Products</h1>
    <?php require_once '11.menu.php'; ?>

    <table border="1">
        <tr>
            <th>SN</th>
            <th>Name</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Action</th>
        </tr>
        <?php foreach ($products as $key => $product) { ?>
            <tr>
                <td><?php echo $key+1 ?></td>
                <td><?php echo $product['name'] ?></td>
                <td><?php echo $product['price'] ?></td>
                <td><?php echo $product['quantity'] ?></td>
                <td>
                    <a onclick="return confirm('are you sure to update?')" href="11.update_product.php?id=<?php echo $product['id'] ?>">Update</a>
                    <a onclick="return confirm('are you sure to delete?')" href="11.delete_product.php?id=<?php echo $product['id'] ?>">Delete</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>
