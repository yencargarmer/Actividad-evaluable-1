<?php
require_once 'autoload.php';

$plantilla = [
    new Patinete("1234BBB", 0.20, true, 80)
    new Furgoneta("5678CCC", 0.50),
    new Patinete("9012DDD", 0.10),
    new Furgoneta("3456EEE", 1),
];

$plantilla[1]->cargar(200);

foreach($plantilla as $vehiculo){
    echo $vehiculo->getInfo() . "<br>";
    echo "Presupuesto 30 min:" . number_format($vehiculo->calcularPrecio(30), 2) . "€<br><br>";
}

$plantilla[0]->marcaOcupada();
echo"Tras marcaOcupado():" . $plantilla[0]->getInfo() . "<br>";

$plantilla[0]->liberar();
echo"Tras liberaro():" . $plantilla[0]->getInfo() . "<br>";