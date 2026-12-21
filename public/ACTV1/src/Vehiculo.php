<?php
class Vehiculo{
    protected $matricula;
    protected $tarifaMinuto;
    protected $disponible;

    function __construct($matricula = "", $tarifaMinuto = 0.0, $disponible = true){
        $this->matricula = $matricula;
        $this->tarifaMinuto = $tarifaMinuto;
        $this->disponible = $disponible;
    }
    
    public function getMatricula(){
        return $this->matricula;
    }

    public function setMatricula($matricula){
        $this->matricual = empty($matricula) ? "0000AAA" : $matricula
    }

    public function getTarifaMinuto(){
        return $this->tarifaMinuto;
    }
    
    public function setTarifaMinuto($tarifaMinuto){
        $this->tarifaMinuto = $tarifaMinuto<=0.15 ? 0.15 : $tarifaMinuto;
    }

    public function getDisponible(){
        return $this->disponible;
    }

    public function setDisponible($disponible){
        $this->disponible = $disponible;
    }

    public function calcularPrecio(int $minutos) : float{
        return $this->tarifaMinuto * $minutos
    }

    public function marcaOcupada() : void{
        return $this->disponible = false;
    }

    public function liberar() :void{
        return $this->disponible = true;
    }

    public function getInfo(): string{
        $estado = $this->disponible ? "disponible" : ocupado;
        return "Matricula: {$this->matricula} | Estado:{$estado} | Tarifa: {$this->tarifaMinuto} €/min";
    }

}