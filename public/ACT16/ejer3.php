<?php
$final=rand(1,100);
$contador=0;
$guarda=[];
$zona=0;
for($sumador=1;$sumador<$final;$sumador++){
    $primo=$sumador;
    $contador=0;
    for($i=1;$i<=$primo;$i++){
        $resto=$primo % $i;
        if($resto==0){
            $contador++;
        }
    }

    if($contador<=2){
        echo"$primo es primo <br>";
        $guarda[]=$primo;
    }else{
        echo"$primo no es primo <br>";
    }
}

var_dump($guarda);