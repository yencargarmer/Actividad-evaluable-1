<?php
class Coche{
    private $marca;
    private $modelo;

    public function getMarca(){
        return $this->marca;
    }
    public function setMarca(){
         $this->$brand;
    }
    public function getModelo(){
        return $this->marca;
    }
    public function setModelo(){
         $this->marca;
    }
    function __construct($marca, $modelo){
        this-> marca=$marca;
        this-> modelo=$modelo;
    }
}
$coche = new Coche();
$coche->setMarca();
$coche->setModelo();

echo $coche->getMarca() . " " . $coche->getModelo();