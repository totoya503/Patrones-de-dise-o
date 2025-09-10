<?php

require_once 'IEstrategiaSalida.php';

class SalidaJson implements IEstrategiaSalida {
    public function mostrarMensaje($mensaje) {
        return json_encode(['tipo' => 'JSON', 'mensaje' => $mensaje]) . "\n";
    }
}