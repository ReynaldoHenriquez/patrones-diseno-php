<?php
require_once 'Heroe.php';
require_once 'Mago.php';
require_once 'EspadaDecorator.php';
require_once 'ArcoDecorator.php';

//  Personaje: Heroe 
$heroe = new Heroe();
echo "Personaje: " . $heroe->getDescripcion() . "\n";
echo "Ataque: " . $heroe->getAtaque() . "\n";

echo "...\n";

// Ahora decoramos al heroe con una espada
$heroeConEspada = new EspadaDecorator($heroe);
echo "Personaje: " . $heroeConEspada->getDescripcion() . "\n";
echo "Ataque: " . $heroeConEspada->getAtaque() . "\n";

echo "--------------------\n";

//  Personaje: Mago
$mago = new Mago();
echo "Personaje: " . $mago->getDescripcion() . "\n";
echo "Ataque: " . $mago->getAtaque() . "\n";

echo "...\n";

// Decoramos al mago con un arco
$magoConArco = new ArcoDecorator($mago);
echo "Personaje: " . $magoConArco->getDescripcion() . "\n";
echo "Ataque: " . $magoConArco->getAtaque() . "\n";

echo "...\n";

// ya se puede decorar al personaje!
$magoConArcoYEspada = new EspadaDecorator($magoConArco);
echo "Personaje: " . $magoConArcoYEspada->getDescripcion() . "\n";
echo "Ataque: " . $magoConArcoYEspada->getAtaque() . "\n";