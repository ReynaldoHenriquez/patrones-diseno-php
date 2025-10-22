<?php
require_once 'Personaje.php';

class Esqueleto implements Personaje {
    public function atacar() {
        echo "El Esqueleto ataca con un hueso!!!!\n";
    }

    public function getVelocidad() {
        return 10;
    }
}