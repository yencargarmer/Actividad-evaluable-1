<?php
class Coche{
    public $marca;
    public $modelo;

public function mostrarInfo(){
echo "Coche:" .$this->marca . " " <div class=""></div>$this->modelo . "<br>";
    }
}
$coche = new Coche();
$coche->marca = "AUDI";
$coche->modelo="A5";

$coche->mostrarInfo();