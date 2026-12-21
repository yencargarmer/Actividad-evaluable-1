<?php
$dia=rand(1,30);
$hora=rand(1,8);
$dinero=rand(50,150);
$res=0;
echo"los dias que trabajo = $dia<br>";
echo"Las horas que trabajo al dia = $hora<br>";
echo "El dinero que trabajo  por hora = $dinero<br>";
for($i=1; $i<=$dia; $i++){
    $total=$hora*$dinero;
    $res=$total+$res;
    echo"en el dia $i llevo ganado $res €<br>";
}
?>