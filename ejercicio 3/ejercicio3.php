<?php

include 'Thor.php';
include 'Ironman.php';
include 'DAnillos.php';
include 'DHacha.php';
include 'DparaHacha.php';

#pruebas con los decoradores

$thor = new Thor();
$ironman = new Iroman();
$thorConAnillos = new DAnillos($thor);
$ironmanConHacha = new DHacha($ironman);
$ironmanConHachaYSuperPoder = new DparaHacha($ironmanConHacha);
echo $thor->armas() . "\n";
echo $thorConAnillos->armas() . "\n";
echo $ironman->armas() . "\n";
echo $ironmanConHacha->armas() . "\n";
echo $ironmanConHachaYSuperPoder->armas() . "\n";
