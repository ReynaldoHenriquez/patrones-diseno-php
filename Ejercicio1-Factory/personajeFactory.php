<?php
require_once 'Esqueleto.php';
require_once 'Zombi.php';

class PersonajeFactory {
    
    // Esto decide que personaje crear
    public function crearPersonaje($nivel) {
        if ($nivel == 'facil') {
            return new Esqueleto();
        } elseif ($nivel == 'dificil') {
            return new Zombi();
        } else {
            return null; // O un personaje por defecto
        }
    }
}