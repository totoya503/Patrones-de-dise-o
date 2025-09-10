<?php

include 'DPersonaje.php';

class DHacha extends DPersonaje{

    public function armas()
    {
        return $this->personaje->armas() . ", tambien lleva una hacha";
    }
}