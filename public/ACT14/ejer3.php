<?php
$al =   rand(1,200);
if($al>29){
    if($al>49){
        if($al>99){
            $total=$al*65;
        } else{
            $total = $al*70;
        }
    } else{
        $total = $al*95;
    }
}else{
    $total=4000;
}
echo "$al <br>";
echo "cuesta $total €";
?>