<?php
$y=0;
$g=1;
while($g<=10){
    $x= rand(100,200) / 100;
    echo"$x, <br>";
    $y= $x + $y;
    $g++;
} 
$total=$y/10;
    echo "el promedio de la altura del grupo $total";

?>