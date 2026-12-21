<?php
$edad= myFuntion(rand(0,99), rand(0,99));
function myFuntion($a, $b){
    return abs($a-$b);
}
echo "la diferencia de esto es $edad";