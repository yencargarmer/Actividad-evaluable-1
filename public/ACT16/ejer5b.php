<?php
$result=[];
$gana1=0;
$gana2=0;
$empate=0;
for($i=0;$i<5;$i++){
    $dado1=rand(2,12);
    $dado2=rand(2,12);
    if($dado1==$dado2){
        $result[]=0;
        $empate++;
    }elseif($dado1<$dado2){
        $result[]=2;
        $gana2++;
    }else{
        $result[]=1;
        $gana1++;
    }
}
if($gana1==$gana2){
    echo"Han empatado.<br>";
}elseif($gana1<$gana2){
    echo "Ha ganado la persona 2.<br> Sus porcentajes son: " . $gana2*100/5 . "%";
}else{
    echo "Ha ganado la persona 1.<br> Sus porcentajes son: " . $gana1*100/5 . "%";
}
var_dump($result);
