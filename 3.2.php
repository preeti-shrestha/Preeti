<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Type</title>
</head>
<body>
    <?php
        $a='Preeti';
        echo '$a = '.gettype($a);
        echo '<br />';

        $a=19;
        echo '$a = '.gettype($a);
        echo '<br />';
        
        $a=42.5;
        echo '$a = '.gettype($a);
        echo '<br />';
        
        $a=TRUE;
        echo '$a = '.gettype($a);
        echo '<br />';
        
        $a=NULL;
        echo '$a = '.gettype($a);
        echo '<br />';
        
        $a=['Preeti'];
        echo '$a = '.gettype($a);
        echo '<br />';
        
        class Datatype{
            private $name;
            function setName($name){
                $this->name=$name;
            }
        }
        $a=new Datatype();
        echo '$a = '.gettype($a);
        echo '<br />';
        
        $a=fopen("3.2.php",'r');
        echo '$a = '.gettype($a);
    ?>
</body>
</html>