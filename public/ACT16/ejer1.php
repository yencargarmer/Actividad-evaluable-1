<?php
$numero=[];
$suma=0;
for($i=0; $i<5;$i++){
    $numero[]=rand(1,70);
    $suma=$numero[$i]+$suma;
}
$total=$suma/count($numero);
echo"$total";