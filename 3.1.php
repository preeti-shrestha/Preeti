<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Functions in PHP</title>
</head>
<body>
    <?php
        $function=['echo','print','print_r','var_dump'];
        
        echo "echo function:";
        echo '<br />';
        echo $function[0];
        echo '<br />';
        echo $function[3];
        echo '<br />';

        echo "print function:";
        echo '<br />';
        print "$function[1] is a type of function";
        echo '<br />';
        print "$function[2] is another type of function";
        echo '<br />';

        echo "print_r function:";
        echo '<br />';
        print_r($function);
        echo '<br />';

        echo "var_dump function:";
        echo '<br />';
        var_dump($function);
    ?>
</body>
</html>