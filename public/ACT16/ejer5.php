<?php
$persona1=[];
$persona2=[];
$sumador1=0;
$sumador2=0;
$x=0;
$y=0;
for($i=0;$i<5;$i++){
    $dado1=rand(2,12);
    $dado2=rand(2,12);
    if($dado1==$dado2){
        $persona1[]=1;
        $persona2[]=1;
    }elseif($dado1<$dado2){
        $persona1[]=0;
        $persona2[]=3;
    }else{
        $persona1[]=3;
        $persona2[]=0;
    }
    if($persona1[$i]==3){
        $x=$x+$persona1[$i];
    }
    if($persona2[$i]==3){
        $y=$y+$persona2[$i];
    }
}

$total1=$x*100/15;
$total2=$y*100/15;
if($total1==$total2){
    echo"Han empatado.<br> Sus porcentajes son $total1 % y $total2 %";
}elseif($total1<$total2){
    echo"Ha ganado la persona 2.<br> Sus porcentajes son $total1 % y $total2 %";
}else{
    echo"Ha ganado la persona 1.<br> Sus porcentajes son $total1 % y $total2 %";
}
var_dump($persona1);
var_dump($persona2);