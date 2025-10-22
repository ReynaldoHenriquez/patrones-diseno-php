<?php
require_once 'ArchivoW7.php';
require_once 'ArchivoW10.php';

// Este adaptador "envuelve" al archivo viejo (W7)
class AdaptadorW10 implements ArchivoW10 {
    
    private $archivoViejo;

    // se recibe el archivo viejo
    public function __construct(ArchivoW7 $archivoViejo) {
        $this->archivoViejo = $archivoViejo;
    }

    // Esta es funcion la entiende W10
    public function getContenidoCompatibleW10() {

        $contenidoViejo = $this->archivoViejo->getContenidoCompatibleW7();
        return "ADAPTADO: " . $contenidoViejo;
    }
}