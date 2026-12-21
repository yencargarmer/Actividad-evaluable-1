<?php
$x=0;
$y=1;
$z=0;
$v=rand(1,100);
for($i=0; $i<=$v; $i++){
    $z=$x+$y;
    $x=$y;
    $y=$z;
    echo"$z<br>";
}