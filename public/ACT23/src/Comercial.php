<?php

class Comercial extends Empleado{
    private float $porcentajeComision;
    private float $ventasRealizadas;
    function __construct(
        $nombre = " ",
        $salario = 0.0,
        $dni = " ",
        $ventasRealizadas = 0.0,
        $porcentajeComision = 0.0
    ){
        parent::__construct($nombre,$salario, $dni);
        $this->porcentajeComision = $porcentajeComision;
        $this->ventasRealizadas = $ventasRealizadas;
    }

    public function calcularSalario() : float{
        $comision = $this->ventasRealizadas * ($this->porcentajeComision /100);
        return parent::calcularSalario() + $comision;
    }
}