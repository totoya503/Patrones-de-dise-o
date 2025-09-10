<?php

#puedes hacer las pruebas con todo aqui por favor?
include 'IEstrategiaSalida.php';
include 'SalidaConsola.php';
include 'SalidaJson.php';
include 'Gestor.php';
include 'SalidaTxt.php';

// Crear una instancia del gestor
$gestor = new Gestor();
$mensaje = "Hola, este es un mensaje de prueba.";


// Usando la estrategia de salida por consola
$gestor->setEstrategiaSalida(new SalidaConsola());
echo $gestor->ejecutarSalida($mensaje);
echo "<br>";

// Usando la estrategia de salida en formato JSON
$gestor->setEstrategiaSalida(new SalidaJson());
echo $gestor->ejecutarSalida($mensaje);
echo "<br>";

// Usando la estrategia de salida en archivo TXT

$gestor->setEstrategiaSalida(new SalidaTxt());
echo $gestor->ejecutarSalida($mensaje);
