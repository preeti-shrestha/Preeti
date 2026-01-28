<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multidimensional Array</title>
</head>
<body>
    <h1>Multidimensional Array</h1>
    <pre>
    <?php
        $students = [
            [20,'Samjana','KTM',56,'samjana@gmail.com'],
            [21,'Sanju','BKT',87,'sanju@gmail.com'],
            [25,'Ranju','BKT',87,'sanju@gmail.com'],

        ];
    ?>
    <table border="1">
        <tr>
            <th>SN</th>
            <th>Roll</th>
            <th>Name</th>
            <th>Address</th>
            <th>Rank</th>
            <th>Email</th>
        </tr>
        <?php for($i=0;$i<count($students);$i++){ ?>
            <tr>
                <td><?php echo $i+1 ?></td>
                <td><?php echo $students[$i][0] ?></td>
                <td><?php echo $students[$i][1] ?></td>
                <td><?php echo $students[$i][2] ?></td>
                <td><?php echo $students[$i][3] ?></td>
                <td><?php echo $students[$i][4] ?></td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>