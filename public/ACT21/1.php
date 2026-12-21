<?php

class Triangle
{
    private float $a;
    private float $b;
    private float $c;

    public function __construct(float $a, float $b, float $c)
    {
        $this->a = $a;
        $this->b = $b;
        $this->c = $c;
    }

    public function getA(): float
    {
        return $this->a;
    }

    public function setA(float $a): void
    {
        $this->a = $a;
    }

    public function getB(): float
    {
        return $this->b;
    }

    public function setB(float $b): void
    {
        $this->b = $b;
    }

    public function getC(): float
    {
        return $this->c;
    }

    public function setC(float $c): void
    {
        $this->c = $c;
    }

    public function perimeter(): float
    {
        return $this->a + $this->b + $this->c;
    }

    public function area(): float
    {
        $s = $this->perimeter() / 2;
        return sqrt($s * ($s - $this->a) * ($s - $this->b) * ($s - $this->c));
    }
}

$t = new Triangle(3, 4, 5);

echo "Perímetro: " . $t->perimeter() . "\n";
echo "Área: " . $t->area() . "\n";

$t->setC(6);
echo "Nuevo lado C: " . $t->getC() . "\n";
echo "Nuevo perímetro: " . $t->perimeter() . "\n";
echo "Nueva área: " . $t->area() . "\n";