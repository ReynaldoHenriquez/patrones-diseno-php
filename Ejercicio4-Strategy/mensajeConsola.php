<?php
require_once 'MensajeStrategy.php';

class MensajeConsola implements MensajeStrategy {
    public function mostrar($mensaje) {
        echo "SALIDA CONSOLA: " . $mensaje . "\n";
    }
}