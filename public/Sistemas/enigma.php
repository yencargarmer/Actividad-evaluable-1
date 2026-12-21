<?php

/*
En este caso, sabemos que la codificación del mensaje se basa en desplazar
cada letra 10 posiciones a la derecha, en el abecedario que utiliza el ejército enemigo.
Con la salvedad de que si se nos acaba el abecedario, hay que volver a empezar.
Es decir, se recorre el abecedario de forma cíclica.

Por lo tanto, para descifrar tenemos que revertir el proceso, desplazando
hacia la izquierda la letra 10 posiciones y si acabamos el abecedario,
volveremos a empezar desde el final.
*/

// array: abecedario que utiliza el ejército enemigo
// lleva un * al final para usarlo como separador
$abecedario = str_split("abcdefghijklmnopqrstuvwxyz*");

// string: mensaje cifrado o encriptado que hemos interceptado del enemigo
+$mensaje = "kck*dojkoaoyjbylaojmkckaaytkjovjvdxobjkjvkbjymry";

// posición dentro del abecedario que utilizamos para descifrar
$posicion = 0;

// array: donde iremos almacenando el mensaje conforme lo vayamos descifrando
$descifrado = [];

// Recorremos el mensaje cifrado para irlo descifrando letra a letra
for ($i = 0; $i < strlen($mensaje); $i++) {

    // Calculamos la posición en el abecedario de la letra del texto cifrado
    $posicion = array_search($mensaje[$i], $abecedario);

    // Desplazamos la posición 10 unidades hacia la izquierda pero...
    $posicion = $posicion - 10;

    // Llegados a este punto, puede ser que la posición sea negativa...
    // si eso sucede, tendremos que hacer un ajuste en
    // la variable $posicion para que funcione de forma cíclica dentro del abecedario

    /*
    if (............) {
        ......................................;
    }
    */

    $descifrado[$i] = $abecedario[$posicion] ?? null;
}

echo implode("", array_map(fn($l) => $l ?? "?", $descifrado)), PHP_EOL;
