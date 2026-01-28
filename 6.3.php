<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $list=["Nepal"=>"Kathmandu","India"=>"New Delhi","Australia"=>"Sydney","Denmark"=>"Copenhagen","Finland"=>"Helsinki","France"=>"Paris","Slovokia"=>"Bratislava","Netherlands"=>"Amsterdam","Portugal"=>"Lisbon","Spain"=>"Madrid"];
        foreach($list as $country=>$capital){
            echo "The capital of ".$country." is ".$capital;
            echo "<br/>";
        }
    ?>
</body>
</html>