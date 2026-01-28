<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multidimentional Array</title>
</head>
<body>
    <?php
        $name=[
            ['roll'=>7,'name'=>'Odette','DBMS'=>40,'SE'=>'70','OS'=>'90','SL'=>'50','NM'=>'55'],
            ['roll'=>13,'name'=>'Ruby','DBMS'=>45,'SE'=>'40','OS'=>'50','SL'=>'20','NM'=>'10'],
        ];
    ?>
    <table border="1">
        <tr>
            <th>SN</th>
            <th>Roll No.</th>
            <th>Name</th>
            <th>DBMS</th>
            <th>SE</th>
            <th>OS</th>
            <th>SL</th>
            <th>NM</th>
            <th>Result</th>
            <th>Total</th>
            <th>Percentage</th>
            <th>Division</th>
        </tr>

        <?php foreach($name as $key=>$value){ ?>
            <tr>
                <td>
                    <?php echo $key+1 ?>
                </td>
                <?php
                    $roll=$value['roll'];
                    $sname=$value['name'];
                    $dbms=$value['DBMS'];
                    $se=$value['SE'];
                    $os=$value['OS'];
                    $sl=$value['SL'];
                    $nm=$value['NM'];
                    
                    //TO PRINT RESULT
                    if($dbms>=40 && $se>=40 && $os>=40 && $sl>=40 && $nm>=40){
                        $result = "PASS";
                    }
                    else{
                        $result = "FAIL";
                    }

                    //TO CALCULATE TOTAL
                    if($result=="PASS"){
                        $total=$dbms+$se+$os+$sl+$nm;
                    }
                    else{
                        $total="-";
                    }

                    //TO CALCULATE PERCENTAGE
                    if($result=="PASS"){
                        $percentage=$total/5;
                    }
                    else{
                        $percentage="-";
                    }

                    //TO DETERMINE DIVISION
                    if($result=="PASS"){
                        if($percentage>=80){
                            $div="Distintion";
                        }
                        elseif($percentage>=70){
                            $div="First Division";
                        }
                        elseif($percentage>=60){
                            $div="Second Division";
                        }
                        elseif($percentage>=50){
                            $div="Third Division";
                        }
                        elseif($percentage>=40){
                            $div="Pass Division";
                        }
                    }
                    else{
                        $div="-";
                    }

                ?>
                <td><?php echo $roll ?></td>
                <td><?php echo $sname ?></td>
                <td><?php echo $dbms ?></td>
                <td><?php echo $se ?></td>
                <td><?php echo $os ?></td>
                <td><?php echo $sl ?></td>
                <td><?php echo $nm ?></td>
                <td><?php echo $result ?></td>
                <td><?php echo $total ?></td>
                <td><?php echo $percentage ?></td>
                <td><?php echo $div ?></td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>