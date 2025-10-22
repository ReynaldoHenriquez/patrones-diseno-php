<?php
require_once 'PersonajeDecorator.php';

class ArcoDecorator extends PersonajeDecorator {

    public function __construct(Personaje $personaje) {
        parent::__construct($personaje);
    }

    // se agrega la nueva funcionalidad
    public function getAtaque() {
        return $this->personaje->getAtaque() + 7;
    }

    public function getDescripcion() {
        return $this->personaje->getDescripcion() . ", con Arco";
    }
}