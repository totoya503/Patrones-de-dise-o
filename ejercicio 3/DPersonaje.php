<?php

require_once 'IPersonaje.php';

class DPersonaje implements IPersonaje{
    protected IPersonaje $personaje;

    public function __construct(IPersonaje $personaje)
    {
        $this->personaje = $personaje;
    }

    public function armas()
    {
        return $this->personaje->armas();
    }
}