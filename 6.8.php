<?php
    $brand=['A'=>'Apple','B'=>'Bird','C'=>'Carbon'];
    print_r($brand);
    echo '<br />';
    echo "String to Lowercase";
    echo '<br />';
    $uppercase=array_map('strtolower',$brand);
    print_r($uppercase);
    echo '<br />';
    echo "String to Uppercase";
    echo '<br />';
    $lowercase=array_map('strtoupper',$brand);
    print_r($lowercase);
?>