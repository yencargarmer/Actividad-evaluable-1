<?php
$y=0;
$i=1;
while($i<=30){
    $x= rand(16,30);
    echo"$x, <br>";
    $y= $x + $y;
    $i++;
} 
$total=$y/30;
    echo "el promedio de la edad de la clase es $total";

?>