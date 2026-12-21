<?php
$x = rand(1,2); //tipo 1=A 2=B
$y = rand(1,2); // tamaño 1 o 2
$k = rand(1,50);
define ("U",5);
if($x==1){
    if($y==1){
        $total=(U+0.20)*$k;
    }else {
        $total=(U+0.30)*$k;
    }
}if($y==1){
     $total=(U-0.30)*$k;
}else {
     $total=(U-0.50)*$k;
}
echo "$x <br>";
echo "$y <br>";
echo "$k <br>";
echo "cuesta $total €";
?>