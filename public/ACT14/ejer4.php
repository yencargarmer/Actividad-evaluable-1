<?php
$t = rand(1,2); // 1=mañana 2=tarde
$d = rand(1,2); // 1=dia habil 2= domingo
$m = rand(1,15);
if($d==1){
    if($t==1){
        if($m<=5){
            $total=($m*1*0.15)+$m*1;
        }elseif($m<=8){
            $total=($m*0.80*0.15)+$m*0.80;
        }elseif($m<=10){
            $total=($m*0.70*0.15)+$m*0.70;
        }else{
            $total=($m*0.50*0.15)+$m*0.50;
        }
    }elseif($m<=5){
            $total=($m*1*0.10)+$m*1;
        }elseif($m<=8){
            $total=($m*0.80*0.10)+$m*0.80;
        }elseif($m<=10){
            $total=($m*0.70*0.10)+$m*0.70;
        }else{
            $total=($m*0.50*0.10)+$m*0.50;
        }
}elseif($m<=5){
        $total=($m*1*0.03)+$m*1;
    }elseif($m<=8){
        $total=($m*0.80*0.03)+$m*0.80;
    }elseif($m<=10){
        $total=($m*0.70*0.03)+$m*0.70;
    }else{
        $total=($m*0.50*0.03)+$m*0.50;
    }
echo "$t<br>";
echo "$d<br>";
echo "$m<br>";
echo "te cuesta $total €";