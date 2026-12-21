<?php
class Patinete extends Vehiculo{
    private $bateria;

    function __construct($matricula = "", $tarifaMinuto = 0.0, $disponible = true, $bateria = 0.0){
        parent::__construct($matricula, $tarifaMinuto, $disponible);
        $this->bateria = $bateria;
    }

    public function getBateria(){
        return $this->bateria;
    }

    public function setBateria($bateria){
        $this->bateria = max(0, min(100, $bateria));
    }

    public function calcularPrecio(int $minutos): float {
        return parent::calcularPrecio($minutos) + 1.00;
    }

    public function getInfo() : string{
        return parent::getInfo(). "| Bateria: {$this->bateria}";
    }


}