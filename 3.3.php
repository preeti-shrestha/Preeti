<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HTML Table</title>
</head>
<body>
    <?php
        $info=['name'=>'Ram Bahadur','address'=>'Lalitpur','email'=>'info@ram.com','phone'=>'9845454545','website'=>'www.ram.com'];
    ?>
    <table border="1">
        <?php foreach($info as $key=>$value){ ?>
            <tr>
                <td><?php echo $key ?></td>
                <td><?php echo $value ?></td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>