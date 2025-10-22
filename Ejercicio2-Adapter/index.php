
<?php
require_once 'AdaptadorW10.php';

// se simula que Windows 10 recibe un archivo de W7
$archivoViejo = new ArchivoW7();

// Usamos el adaptador para "convertirlo"
$adaptador = new AdaptadorW10($archivoViejo);

// Ahora Windows 10 puede usarlo sin problemas
// porque el adaptador tiene la funcion que W10 espera
function abrirEnWindows10(ArchivoW10 $archivo) {
    echo "Windows 10 abrio el archivo y leyo: ";
    echo $archivo->getContenidoCompatibleW10() . "\n";
}

// se la pasamos el adaptador a Windows 10
abrirEnWindows10($adaptador);