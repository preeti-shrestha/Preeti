<?php
    function uniquerandomNumbers($min,$max,$quantity){
        $range=range($min,$max);
        shuffle($range);
        print_r(array_slice($range,0,$quantity));
    }
    uniquerandomNumbers(7,77,7);
?>