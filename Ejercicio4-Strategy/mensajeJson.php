<?php
require_once 'MensajeStrategy.php';

class MensajeJson implements MensajeStrategy {
    public function mostrar($mensaje) {
        echo json_encode(['mensaje' => $mensaje]) . "\n";
    }
}