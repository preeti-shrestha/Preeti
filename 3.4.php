<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multidimensional Array</title>
    <style>
        .Pass {
            background:green;
        }
        .Fail {
            background:red;
        }
        .black{
            background: black;
            color:white;
        }
        .gray{
            background: gray;
            color: white;
        }
    </style>
</head>
<body>
    <?php
        $students=[
            ['name'=>'Rajesh','roll'=>25,'web'=>56,'dbms'=>89,'econ'=>57,'dsa'=>64,'acc'=>98],
            ['name'=>'Hari','roll'=>5,'web'=>56,'dbms'=>89,'econ'=>57,'dsa'=>64,'acc'=>98],
            ['name'=>'Shyam','roll'=>6,'web'=>54,'dbms'=>79,'econ'=>57,'dsa'=>69,'acc'=>98],
            ['name'=>'Rita','roll'=>10,'web'=>16,'dbms'=>89,'econ'=>56,'dsa'=>64,'acc'=>98],
            ['name'=>'Gita','roll'=>4,'web'=>56,'dbms'=>89,'econ'=>57,'dsa'=>69,'acc'=>98],
            ['name'=>'Sita','roll'=>24,'web'=>56,'dbms'=>99,'econ'=>57,'dsa'=>24,'acc'=>98],
            ['name'=>'Mita','roll'=>23,'web'=>56,'dbms'=>99,'econ'=>57,'dsa'=>24,'acc'=>98],
            ['name'=>'Lita','roll'=>22,'web'=>56,'dbms'=>99,'econ'=>57,'dsa'=>24,'acc'=>98]
        ];
    ?>
    <h4>Mark Ledger</h4>
    <table border="1">
        <tr>
            <th>SN</th>
            <th>Name</th>
            <th>Roll</th>
            <th>Web Tech II</th>
            <th>DBMS</th>
            <th>Economics</th>     
            <th>DSA</th>
            <th>Account</th>
            <th>Total</th>
            <th>Result</th>
        </tr>
        <?php foreach($students as $index=>$data){ ?>
            <?php
                $web=$data['web'];
                $dbms=$data['dbms'];
                $econ=$data['econ'];
                $dsa=$data['dsa'];
                $acc=$data['acc'];
                
                $total=$web+$dbms+$econ+$dsa+$acc;

                if($web<40 || $dbms<40 || $econ<40 || $dsa<40 || $acc<40){
                    $result='Fail';
                }
                else{
                    $result='Pass';
                }
            ?>

            <tr class='<?php echo $result ?>' >
                <td><?php echo $index+1 ?></td>
                <td><?php echo $data['name'] ?></td>
                <td><?php echo $data['roll'] ?></td>
                <td><?php echo $web ?></td>
                <td><?php echo $dbms ?></td>
                <td><?php echo $econ ?></td>
                <td><?php echo $dsa ?></td>
                <td><?php echo $acc ?></td>
                <td><?php echo $total ?></td>
                <td><?php echo $result ?></td>
            </tr>
        <?php }?>
    </table>
    <h4>Alternate Color</h4>
    <table border="1">
        <tr>
            <th>SN</th>
            <th>Name</th>
            <th>Roll</th>
            <th>Web Tech II</th>
            <th>DBMS</th>
            <th>Economics</th>     
            <th>DSA</th>
            <th>Account</th>
            <th>Total</th>
            <th>Result</th>
        </tr>
        <?php foreach($students as $index=>$data){ ?>
            <?php
                $web=$data['web'];
                $dbms=$data['dbms'];
                $econ=$data['econ'];
                $dsa=$data['dsa'];
                $acc=$data['acc'];
                
                $total=$web+$dbms+$econ+$dsa+$acc;

                if($web<40 || $dbms<40 || $econ<40 || $dsa<40 || $acc<40){
                    $result='Fail';
                }
                else{
                    $result='Pass';
                }
                if($index%2==0){
                    $bg='black';
                }
                else{
                    $bg='gray';
                }
            ?>

            <tr class='<?php echo $bg ?>'>
                <td><?php echo $index+1 ?></td>
                <td><?php echo $data['name'] ?></td>
                <td><?php echo $data['roll'] ?></td>
                <td><?php echo $web ?></td>
                <td><?php echo $dbms ?></td>
                <td><?php echo $econ ?></td>
                <td><?php echo $dsa ?></td>
                <td><?php echo $acc ?></td>
                <td><?php echo $total ?></td>
                <td class='<?php echo $result ?>'>
                    <?php echo $result ?>
                </td>
            </tr>
        <?php }?>
    </table>
</body>
</html>