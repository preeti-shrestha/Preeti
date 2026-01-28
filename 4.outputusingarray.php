<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Output Using Array</title>
</head>
<body>
    <?php
        function lineBreak(){
            echo '<br />';
        }
        echo "To Print Unordered List Using Numeric Array Index (For Loop)";
        lineBreak();
        $name1=['Argus','Bane','Cici','Diggie'];
        echo '<ul>';
            for($x=0;$x<count($name1);$x++)
            {
                echo "<li>$name1[$x]</li>";
            }
        echo '</ul>';
        echo "To Print Table Using Numeric Array Index (For Loop)";
        lineBreak();
        $name2=['Esmeralda','Faramis','Gloo','Irithel'];
        echo '<table border="1">';
                for($y=0;$y<count($name2);$y++)
                {
                    echo "<tr>
                        <td>.$y'+1'.</td>;
                        <td>.$name2[$y].</td>;
                    </tr>";
                }
        echo '</table>';
        lineBreak();
        echo "To Print Table Using Associative Array Index (For Each Loop)";
        lineBreak();
        $name3=['Name'=>'Odette','Address'=>'Land of Dawn','Age'=>20,'Phone'=>'9876543219'];
        echo '<table border="1">';
            foreach($name3 as $key=>$value){
                echo '<tr>';
                    echo "<td>$key</td>";
                    echo "<td>$value</td>";
                echo '</tr>';
            }
        echo '</table>';
    ?>
</body>
</html>