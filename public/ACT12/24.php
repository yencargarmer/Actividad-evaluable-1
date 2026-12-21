<?php
$x = 2067;
if ($x > 2500){
     $y = $x * 0.15;
     $resultado = $x - $y;
     echo"Son $resultado €";
} else {
    $y = $x * 0.08;
    $resultado = $x - $y;
    echo"SON $resultado € ";
}
?>