<?php
$i=0;
$x=rand(1,100);

do {
    echo"$x, ";
    $x= $x + rand(1,100);
    $i++;
} while($i<=10)

?>