<?php
require_once 'Personaje.php';

class Zombi implements Personaje {
    public function atacar() {
        echo "El Zombi ataca con un mordisco lento!!!\n";
    }

    public function getVelocidad() {
        return 5;
    }
}