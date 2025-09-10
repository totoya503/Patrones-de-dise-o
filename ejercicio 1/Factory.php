<?php
class Factory {

    public static function crearPersonaje($nivel) : Personaje{
        if($nivel == "facil"){
            return new Esqueleto();
        }else if($nivel == "dificil"){
            return new Zombie();
        }else{
            throw new Exception("Escoge un grado de dificultad");
        }
    }
}