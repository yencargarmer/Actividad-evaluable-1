<?php
$y=0;
for($i=0; $i<=30; $i++){
    $x= rand(16,30);
    echo"$x, <br>";
    $y= $x + $y;
}
$total=$y/30;
    echo "el promedio de la edad de la clase es $total";

?>