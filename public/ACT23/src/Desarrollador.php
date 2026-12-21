<?php

class Desarrollador extends Empleado{
    private float $plusTecnico;
    private $lenprincipal;
    function __construct(
        $nombre = " ",
        $salario = 0.0,
        $dni = " ",
        $lenprincipal = " ",
        $plusTecnico = 0.0
    ){
        parent::__construct($nombre,$salario, $dni);
        $this->plusTecnico = $plusTecnico;
        $this->lenprincipal = $lenprincipal;
    }

    public function calcularSalario() : float{
        return parent::calcularSalario() + $this->plusTecnico;
    }
}