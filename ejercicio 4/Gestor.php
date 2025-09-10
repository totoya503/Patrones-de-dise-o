<?php
class Gestor {
    private IEstrategiaSalida $estrategia;

    // Método para establecer la estrategia de salida
    public function setEstrategiaSalida(IEstrategiaSalida $estrategia) {
        $this->estrategia = $estrategia;
    }

    // Método para mostrar el mensaje usando la estrategia actual
    public function ejecutarSalida($mensaje) {
        return $this->estrategia->mostrarMensaje($mensaje);
    }
}