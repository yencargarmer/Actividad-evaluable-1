<?php
$clasificacion=["Ana","Oswaldo","Raul","Celia","Maria","Antonio"];
var_dump($clasificacion);
array_splice($clasificacion,2,2,["Celia","Raul"]);
var_dump($clasificacion);
$clasificacion = array_slice($clasificacion, 0, 5);
var_dump($clasificacion);
array_splice($clasificacion, 0,0,["Roberto","Amaya"]);
var_dump($clasificacion);
array_unshift($clasificacion,"Marta");
var_dump($clasificacion);