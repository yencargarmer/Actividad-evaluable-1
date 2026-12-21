<?php

class Perro extends Animal{
    function __construct($nombre = ""){
        parent::__construct($nombre);
    }
        public function hacerSonido(){
          return "guau";
        }
        public function presentacion()
    {
        return "Soy un perro llamado " . $this->nombre;
    }
}