<?php
require_once 'MensajeStrategy.php';

class MensajeTxt implements MensajeStrategy {
    public function mostrar($mensaje) {
        file_put_contents('mensaje.txt', $mensaje);
        echo "SALIDA TXT: Mensaje guardado en mensaje.txt\n";
    }
}