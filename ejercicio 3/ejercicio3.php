<?php

include 'Thor.php';
include 'Ironman.php';
include 'DAnillos.php';
include 'DHacha.php';
include 'DparaHacha.php';



$thor = new Thor();
$ironman = new Iroman();
$thorConAnillos = new DAnillos($thor);
$ironmanConHacha = new DHacha($ironman);
$ironmanConHachaYSuperPoder = new DparaHacha($ironmanConHacha);
echo $thor->armas() . "<br>";
echo $thorConAnillos->armas() . "<br>";
echo $ironman->armas() . "<br>";
echo $ironmanConHacha->armas() . "<br>";
echo $ironmanConHachaYSuperPoder->armas() . "<br>";
