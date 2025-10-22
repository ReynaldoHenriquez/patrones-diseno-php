<?php
require_once 'Personaje.php';

// Este es el decorador base
abstract class PersonajeDecorator implements Personaje {
    
    protected $personaje;

    public function __construct(Personaje $personaje) {
        $this->personaje = $personaje;
    }

    // Pasa la llamada al objeto original
    public function getAtaque() {
        return $this->personaje->getAtaque();
    }

    public function getDescripcion() {
        return $this->personaje->getDescripcion();
    }
}