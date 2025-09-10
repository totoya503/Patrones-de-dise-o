<?php

require_once 'DHacha.php';

class DparaHacha extends DHacha{

    public function armas()
    {
        return $this->personaje->armas() . ", la hacha tiene un super poder";
    }
}