<?php
$mes=["Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre"];

for($i=1; $i<=10; $i++){
    $dia=rand(1,30);
    $numero=rand(0,11);
    $mes[$numero];
    if($mes[$numero]==1){
        if($dia>28){
            echo"NO existe la fecha <br>";
        }
        else{
            $x=$mes[$numero];
            echo"fecha $i : $dia de $x de 2018 <br>";
        }
    }else{
        $x=$mes[$numero];
        echo"fecha $i : $dia de $x de 2018 <br>";
    }
}