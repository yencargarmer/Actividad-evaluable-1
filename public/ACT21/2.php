<?php

class Average {
    private $numero1;
    private $numero2;
    private $numero3;

    public function __construct (float $numero1, float $numero2, float $numero3){
        $this->a = $numero1;
        $this->b = $numero2;
        $this->c = $numero3;
    }
    
    public function getnumero1(): float{
        return $this->a;
    }
    public function setnumero1(float $numero1): void{
        $this->a = $numero1;
    }
    public function getnumero2(): float{
        return $this->b;
    }
    public function setnumero2(float $numero2): void{
        $this->b = $numero2;
    }
    public function getnumero3(): float{
        return $this->c;
    }
    public function setnumero3(float $numero3): void{
        $this->c = $numero3;
    }
    public function printAverage(): void{
        $average = ($this->a + $this->b + $this->c)/3;
        echo "promedio: " . $average . PHP_EOL;
    }    
}