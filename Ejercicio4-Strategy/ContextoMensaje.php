<?php
require_once 'MensajeStrategy.php';

// se usa una estrategia y la usa
class ContextoMensaje {
    
    private $estrategia;

    // la estrategia que se va a usar
    public function __construct(MensajeStrategy $estrategia) {
        $this->estrategia = $estrategia;
    }

    // Permite cambiar la estrategia en cualquier momento
    public function setEstrategia(MensajeStrategy $estrategia) {
        $this->estrategia = $estrategia;
    }
    
    public function mostrarMensaje($mensaje) {
        $this->estrategia->mostrar($mensaje);
    }
}