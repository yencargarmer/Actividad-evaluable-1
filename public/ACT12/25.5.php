<?php
$a = 17;
$b = 17;
$c = 17;

if (($a == $b) && ($a == $c)) {
    echo "son iguales <br>";
} elseif (($a == $b) && ($a > $c)) {
    echo "a y b son la mayor <br>";
} elseif (($a > $b) && ($a == $c)) {
    echo "a y c son las mayores <br>";
} elseif (($b > $a) && ($b == $c)) {
    echo "b y c son las mayores <br>";
} elseif (($a > $b) && ($a > $c)) {
    echo "a es la mayor <br>";
} elseif (($b > $a) && ($b > $c)) {
    echo "b es la mayor <br>";
} else {
    echo "c es la mayor <br>";
}
echo"a = $a <br> b = $b <br> c = $c"
?>