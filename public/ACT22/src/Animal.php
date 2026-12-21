<?php
class Animal{
    protected $nombre;

    function __construct($nombre = ""){
        $this->nombre = $nombre;
    }

    public function getNombre(){
        return $this->nombre;
    }

    public function hacerSonido(){
       return "Sonido generico";
    }
    public function presentacion()
    {
        return "Soy un animal llamado " . $this->nombre;
    }

}


