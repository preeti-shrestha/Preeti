<?php
    $temp=[50,60,70,90,42,62,52,87,32,45,75,25,60,61,66,65,57,65,32,45,75,45,45,55,56,57,58,59,60,61,62,63,64];
    function calculateAvg(){
        $numargs=func_num_args();
        $num_list=func_get_args();
        $num_sum=0;
        for($i=0;$i<$numargs;$i++){
            $num_sum += $num_list[$i];
        }
        $avg_weight = $num_sum/$numargs;
        echo 'The average weight is : '.$avg_weight;
    }
    calculateAvg(50,60,70,90,42,62,52,87,32,45,75,25,60,61,66,65,57,65,32,45,75,45,45,55,56,57,58,59,60,61,62,63,64); 

    echo '<br />';
    $temp_unique = array_unique($temp,SORT_NUMERIC);
    echo "Five Lowest Weights:";
    sort($temp_unique);
    for($l=0;$l<5;$l++){
        echo '<br />';
        print_r($temp_unique[$l]);
    }

    echo '<br />';
    echo "Five Highest Weights:";
    rsort($temp_unique);
    for($l=0;$l<5;$l++){
        echo '<br />';
        print_r($temp_unique[$l]);
    }
?>