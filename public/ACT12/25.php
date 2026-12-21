<?php
$a = 1;
$b = 15;
$c = 17;
if($a == $b){
    if ($a == $c){
        echo "son todos iguales <br>";
    } elseif ($a > $c){
        echo "a y b son las mayores <br>";
    } else{
        echo "c es la mayor <br>";
    }
} elseif ($a == $c){
    if ($a > $b){
        echo "a y c son las mayores <br>";
    } else {
        echo "b es la mayor <br>";
    }
}elseif ($a > $c){
    if ($a > $b){
        echo "a es la mayor <br>";
    } else
    echo "$b es la mayor <br>";
}elseif ($c == $b){
    echo " c y b son iguales <br>";
} elseif ($c > $b){
    echo "c es la mayor <br>";
} else{
    "b es la mayor <br>";
}
echo"a = $a <br> b = $b <br> c = $c"
?>