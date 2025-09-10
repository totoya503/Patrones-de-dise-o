<?php

require_once 'IEstrategiaSalida.php';

class SalidaTxt implements IEstrategiaSalida {
    private $nombreArchivo;

    public function __construct($nombreArchivo = 'salida.txt') {
        $this->nombreArchivo = $nombreArchivo;
    }

    public function mostrarMensaje($mensaje) {
        file_put_contents($this->nombreArchivo, "Salida en TXT: " . $mensaje . "\n", FILE_APPEND);
        return "Mensaje guardado en " . $this->nombreArchivo . "\n";
    }
}