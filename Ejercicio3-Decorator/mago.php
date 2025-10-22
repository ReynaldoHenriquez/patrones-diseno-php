<?php
require_once 'Personaje.php';

class Mago implements Personaje {
    public function getAtaque() {
        return 5; // Ataque base
    }

    public function getDescripcion() {
        return "Mago";
    }
}