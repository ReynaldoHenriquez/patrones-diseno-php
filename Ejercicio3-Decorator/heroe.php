<?php
require_once 'Personaje.php';

class Heroe implements Personaje {
    public function getAtaque() {
        return 10; // Ataque base
    }

    public function getDescripcion() {
        return "Heroe";
    }
}