<?php
$tiempo = rand(1,2); // 1=mañana 2=tarde
$dia = rand(1,2); // 1=dia habil 2= domingo
$minuto = rand(1,15);
$total=0
for($i=0; $i==$minuto; $i++){
    if($i<=5){
        $total=$total+1;
    }eleseif($i<=8){
        $total=$total+0.80;
    }elseif($i<=10){
        $total=$total+0.70;
    }else {
        $total=$total+0.50;
    }
}
if($dia==1 && $tiempo==1){
    $res=$total*0.15
}elseif($dia==1 && $tiempo==2){

}

