<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Array</title>
</head>
<body>
    <?php
        $array=[1,2,3,4,5];
        echo '<br />';
        print_r($array);
        echo '<br />';
        array_splice($array,2,0,'$');    
        echo '<br />';
        print_r($array);        
    ?>
</body>
</html>