<?php
$numero1=[];
$numero2=[];

$dim1=rand(3,5);
$dim2=rand(3,5);
if ($dim1==$dim2){
    for($i=0; $i<$dim1; $i++){
    $numero1[]=rand(1,10);
    $numero2[]=rand(1,10);
    $total=$numero1[$i]*$numero2[$i];
    echo"$total<br>";
    }
}else{
    echo "Dimensiones distintas";
}
var_dump($numero1);
var_dump($numero2);