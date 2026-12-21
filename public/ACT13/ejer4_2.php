<?php
$y=0;
$i=1;
do{
    $x= rand(16,30);
    echo"$x, <br>";
    $y= $x + $y;
    $i++;
}
while($i<=30);
    $total=$y/30;
        echo "el promedio de la edad de la clase es $total";
?>