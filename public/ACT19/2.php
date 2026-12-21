<?php
$numeros= mynumero(rand(1,10));
function mynumero($a){
    $romanos =["nada","I","II", "III", "IV", "V", "VI", "VII", "VIII", "IX", "X"];
    echo "$romanos[$a]";
}