<?php

require_once 'DPersonaje.php';

class DAnillos extends DPersonaje{

    public function armas()
    {
        return $this->personaje->armas() . ", tambien lleva los anillos de thanos";
    }
}