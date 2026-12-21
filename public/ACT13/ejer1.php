<?php
$x= rand(1,100);
$i=1;
while($i<=10){
    echo"$x, ";
    $x= $x + rand(1,100);
    $i++;
} 
    echo "$x";

?>