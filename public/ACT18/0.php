<?php
$ejemplo=[
    [1,12,4,8,0],
    [23,48,3,7,9,6]
];
for($i=0; $i< count($ejemplo); $i++){
    for($j=0 ;$j<count($ejemplo[$i]); $j++){
        echo$ejemplo[$i][$j] . " ";
    }
    echo "<br>";
}