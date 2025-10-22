<?php
// el sistema viejo que se usara
class ArchivoW7 {
    private $contenidoWord;

    public function __construct() {
        $this->contenidoWord = "Contenido de Word 97-2003";
    }

    // Esta es la funcion 
    public function getContenidoCompatibleW7() {
        return $this->contenidoWord;
    }
}