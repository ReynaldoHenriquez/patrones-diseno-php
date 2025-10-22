<?php
require_once 'PersonajeFactory.php';

// Creamos la fabrica
$fabrica = new PersonajeFactory();

//se prueba el nivel facil
echo "Iniciando nivel EASY:\n";
$personajeFacil = $fabrica->crearPersonaje('facil');
$personajeFacil->atacar();
echo "Velocidad: " . $personajeFacil->getVelocidad() . "\n";

echo "--------------------\n";

//se prueba el nivel dificil
echo "Iniciando nivel DIFICUT:\n";
$personajeDificil = $fabrica->crearPersonaje('dificil');
$personajeDificil->atacar();
echo "Velocidad: " . $personajeDificil->getVelocidad() . "\n";