<?php
$X = rand(1,500);
if($X>=200){
    if($X>300){
        $res = $X*75;
    }else {
        $res = $X*85;
    }
}else{
    $res = $X*95;
}
echo "$X <br>";
echo "Cuesta $res €";
?>