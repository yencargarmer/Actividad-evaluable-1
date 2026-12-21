<?php

class Empleado{
    protected $nombre;
    protected float $salario;
    protected $dni;

    function __construct(
        $nombre = " ",
        $salario = 0.0,
        $dni = " ")
        {
            $this->nombre = $nombre;
            $this->salario = $salario;
            $this->dni= $dni;

    }

    public function getNombre(){
        return $this->nombre;
    }

    public function calcularSalario(): float{
        return $this->salario;
    }

}