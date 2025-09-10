<?php

include 'Factory.php';
include 'Personaje.php';

#clases 
class Esqueleto implements Personaje{
    public function velocidad()
    {
        echo "El esqueleto corre rapido";
    }

    public function ataque()
    {
        echo "El esqueleto ataca con un hueso";
    }
}

class Zombie implements Personaje{
    public function velocidad()
    {
        echo "El zombie corre lento";
    }

    public function ataque()
    {
        echo "El zombi ataca con una espada";
    }
}

$esqueleto = Factory::crearPersonaje("facil");
$esqueleto->velocidad();
echo ", ";
$esqueleto->ataque();
echo "<br>";
$zombie = Factory::crearPersonaje("dificil");
$zombie->velocidad();
echo ", ";
$zombie->ataque();
echo "<br>";