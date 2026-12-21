<?php
class Furgoneta extends Vehiculo{
    private float $kgcargados;

    function __construct($matricula = "", $tarifaMinuto = 0.0, $disponible = true, $kgcargados = 0.0){
        parent::__construct($matricula, $tarifaMinuto, $disponible);
        $this->kgcargado = $kgcargados;
    }

    public function getKgcargado(){
        return $this->kgcargado;
    }

    public function setKgcargado($kgcargados){
        $this->kgcargado = max(0, $kg);
    }

    public function cargar(float $kg): void{
        $this->kgCargados +=max(0, $kg)
    }

    public function calcularPrecio(int $minutos): float {
        return parent::calcularPrecio($minutos) + $this->kgcargado * 0.02;
    }

    public function getInfo() : string{
        return parent::getInfo(). "| Kg Cargados: {$this->kgcargado}";
    }


}