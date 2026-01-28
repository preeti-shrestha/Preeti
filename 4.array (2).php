<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Array</title>
</head>
<body>
    <?php
        //to define array use array() method or []
        $students = ['Rina','Ritu','Ranju','Sanju'];
        print_r($students);
        echo count($students);
        echo '<ul>';
        //access data using loop
        for ($i=0; $i <count($students) ; $i++) { 
            echo '<li>' . $students[$i] . '</li>';    
        }
        echo '</ul>';

        echo '<table border="1">';
        //access data using loop
        for ($i=0; $i <count($students) ; $i++) { 
            echo '<tr><td>' . ($i+1) . '</td><td>' 
            . $students[$i] . '</td></tr>';    
        }
        echo '</table>';
        //associative index array

    ?>
</body>
</html>