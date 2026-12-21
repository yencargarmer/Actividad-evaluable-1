<?php
require_once 'autoload.php';

$perro = new Perro("Laika");
$gato = new Gato("Saturno");

echo $perro->presentacion() . " hace: " . $perro->hacerSonido() . "<br>";
echo $gato->presentacion() . " hace: " . $gato->hacerSonido() . "<br>";