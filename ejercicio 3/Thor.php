<?php

require_once 'IPersonaje.php';

class Thor implements IPersonaje{

    public function armas()
    {
        return "Thor tiene su martillo";
    }
}