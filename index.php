<?php

require_once 'JuegoFisico.php';
require_once 'JuegoDigital.php';

echo "<pre>";

echo "=========== SISTEMA DE INVENTARIO DE VIDEOJUEGOS ===========\n\n";

// Se crea un arreglo de tipo Videojuego
// Aquí se demuestra el polimorfismo
$inventario = [

    new JuegoFisico(
        "The Witcher 3",
        "PC",
        29.99,
        3,
        "Estante A"
    ),

    new JuegoDigital(
        "Street Fighter 6",
        "PS5",
        59.99,
        2,
        80
    )

];

echo "Información del inventario\n\n";

foreach($inventario as $juego){

    echo $juego->obtenerInfo();

    $juego->vender();

    echo "-----------------------------------------\n";

}

// Métodos exclusivos

echo "\nMétodos exclusivos\n\n";

$inventario[0]->enviarSucursal();

$inventario[1]->descargar();

echo "</pre>";

?>