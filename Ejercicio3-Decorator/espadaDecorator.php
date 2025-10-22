<?php
require_once 'PersonajeDecorator.php';

class EspadaDecorator extends PersonajeDecorator {

    public function __construct(Personaje $personaje) {
        parent::__construct($personaje);
    }

    public function getAtaque() {
        // le suma el bonus de la espada
        return $this->personaje->getAtaque() + 15;
    }

    public function getDescripcion() {
        return $this->personaje->getDescripcion() . ", con Espada";
    }
}