    <?php
        $x=[1,2,3,4,5];
        echo "Before Delete:";
        echo '<br />';
        print_r($x);
        echo '<br />';
        echo "After Delete:";
        array_splice($x,3,1);
        echo '<br />';
        print_r($x);
    ?>
