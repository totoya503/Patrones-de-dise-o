<?php

require_once 'IEstrategiaSalida.php';

class SalidaConsola implements IEstrategiaSalida {
    public function mostrarMensaje($mensaje) {
        return "Salida por Consola: " . $mensaje . "\n";
    }
}