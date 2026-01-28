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
            ['roll' => 20,'name' => 'Samjana','address' => 'KTM','rank' => 56,'email' => 'samjana@gmail.com'],
            ['name' => 'Sanju','roll' => 21,'address' => 'NBKT','rank' => 87,'email' => 'sanju@gmail.com'],
        ];
        print_r($students);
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
                <td><?php echo $students[$i]['roll'] ?></td>
                <td><?php echo $students[$i]['name'] ?></td>
                <td><?php echo $students[$i]['address'] ?></td>
                <td><?php echo $students[$i]['rank'] ?></td>
                <td><?php echo $students[$i]['email'] ?></td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>