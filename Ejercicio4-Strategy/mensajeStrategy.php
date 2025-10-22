<?php
//se Define la operacion que todas las estrategias deben hacer
interface MensajeStrategy {
    public function mostrar($mensaje);
}