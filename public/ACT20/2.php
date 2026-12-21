<?php
class Coche{
    private $marca;
    private $modelo;

    public function getMarca(){
        return $this->marca;
    }
    public function setMarca(){
        return $this->$brand;
    }
    public function getModelo(){
        return $this->marca;
    }
    public function setModelo(){
        return $this->marca;
    }
}
$coche = new Coche();
$coche->setMarca("AUDI");
$coche->setModelo("A5");

echo $coche->getMarca() . " " . $coche->getModelo();