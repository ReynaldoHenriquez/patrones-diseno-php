<?php
require_once 'ContextoMensaje.php';
require_once 'MensajeConsola.php';
require_once 'MensajeJson.php';
require_once 'MensajeTxt.php';

$mensaje = "Hola mundo patrones de diseno";

// se usa la estrategia de Consola
$contexto = new ContextoMensaje(new MensajeConsola());
$contexto->mostrarMensaje($mensaje);

echo "...\n";

// se cambia la estrategia a JSON
$contexto->setEstrategia(new MensajeJson());
$contexto->mostrarMensaje($mensaje);

echo "...\n";

// se cambia la estrategia a TXT
$contexto->setEstrategia(new MensajeTxt());
$contexto->mostrarMensaje($mensaje);