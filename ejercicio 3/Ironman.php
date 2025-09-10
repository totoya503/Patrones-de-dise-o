<?php

include 'IPersonaje.php';

class Iroman implements IPersonaje{

    public function armas()
    {
        return "Iroman tiene su traje";
    }
}