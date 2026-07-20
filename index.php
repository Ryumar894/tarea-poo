<?php

require_once 'JuegoFisico.php';
require_once 'JuegoDigital.php';

echo "<pre>";

echo "=========== SISTEMA DE INVENTARIO DE VIDEOJUEGOS ===========\n\n";

// Crear objetos de las clases derivadas
$juego1 = new JuegoFisico(
    "The Witcher 3",
    "PC",
    29.99,
    3,
    "Estante A"
);

$juego2 = new JuegoDigital(
    "Street Fighter 6",
    "PS5",
    59.99,
    2,
    80
);

// Mostrar informacion
echo "Informacion de los videojuegos:\n\n";

echo $juego1->obtenerInfo();
echo "\n";

echo $juego2->obtenerInfo();
echo "\n";

echo "-----------------------------------------\n";

// Vender juegos
echo "Procesando ventas:\n\n";

$juego1->vender();
$juego2->vender();

echo "\n-----------------------------------------\n";

// Mostrar informacion actualizada
echo "Inventario actualizado:\n\n";

echo $juego1->obtenerInfo();
echo "\n";

echo $juego2->obtenerInfo();
echo "\n";

echo "-----------------------------------------\n";

// Metodos exclusivos
echo "Metodos exclusivos de las clases derivadas:\n\n";

$juego1->enviarSucursal();

$juego2->descargar();

echo "</pre>";
?>