<?php
$marks = [
    ['roll' => 56,'name' => 'Rasmi','OS' => 56,'NM' => 44,'SE' => 38,'SL' => 57,'DBMS' => 89],
    ['roll' => 87,'name' => 'Ranju','OS' => 40,'NM' => 55,'SE' => 78,'SL' => 77,'DBMS' => 99],
    ['roll' => 63,'name' => 'Ritu','OS' => 87,'NM' => 66,'SE' => 48,'SL' => 67,'DBMS' => 79],
    ['roll' => 97,'name' => 'Nitu','OS' => 88,'NM' => 77,'SE' => 98,'SL' => 87,'DBMS' => 69],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Array with Loop</title>
    <style>
        .Pass {
            background:green;
        }
        .Fail {
            background:red;
        }
    </style>
</head>
<body>
    <h1>Marks Data</h1>
    <table border="1">
        <tr>
            <th>SN</th>
            <th>Name</th>
            <th>Roll</th>
            <th>OS</th>
            <th>NM</th>
            <th>SE</th>
            <th>SL</th>
            <th>DBMS</th>
            <th>Result</th>
            <th>Total</th>
            <th>Average</th>
            <th>Division</th>
        </tr>
        <?php foreach ($marks as $key => $mark) { 
            $result = 'Pass';
            $total = $mark['OS']+$mark['NM']+$mark['SE']+$mark['SL']+$mark['DBMS'];
            $avg= $total / 5;
            if($avg >= 80){
                $div = 'Distinction';
            } else  if($avg >= 60 && $avg < 80){
                $div = 'First';
            } else  if($avg >= 50 && $avg < 60){
                $div = 'Second';
            }  else {
                $div = 'Third';
            }
            if($mark['OS'] < 40 || $mark['NM'] < 40 || $mark['SE'] < 40 || $mark['SL'] < 40 || $mark['DBMS'] < 40  )
            {
                $result = 'Fail';
                $total = '-';
                $avg = '-';
                $div = '-';
            }
            ?>
            <tr class='<?php echo $result ?>'>
                <td><?php echo $key+1 ?></td>
                <td><?php echo $mark['name'] ?></td>
                <td><?php echo $mark['roll'] ?></td>
                <td><?php echo $mark['OS'] ?></td>
                <td><?php echo $mark['NM'] ?></td>
                <td><?php echo $mark['SE'] ?></td>
                <td><?php echo $mark['SL'] ?></td>
                <td><?php echo $mark['DBMS'] ?></td>
                <td><?php echo $result; ?></td>
                <td><?php echo $total;  ?></td>
                <td><?php echo $avg;  ?></td>
                <td><?php echo $div;  ?></td>

            </tr> 
        <?php } ?>
    </table>
</body>
</html>