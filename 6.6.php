<?php
    $array=["Ram"=>31,"Hari"=>41,"Sita"=>39,"Gita"=>40];
    $key=array_keys($array);
    print_r($array);
    echo '<br />';
    echo "a) ascending order sort by value";
    echo '<br />';
    array_multisort($array,SORT_ASC,$key);
    print_r($array);
    echo '<br />';
    echo "b) ascending order sort by key";
    echo '<br />';
    ksort($array);
    print_r($array);
    echo '<br />';
    echo "c) ascending order sort by value";
    echo '<br />';
    array_multisort($array,SORT_DESC,$key);
    print_r($array);
    echo '<br />';
    echo "d) ascending order sort by key";
    echo '<br />';
    krsort($array);
    print_r($array);
?>