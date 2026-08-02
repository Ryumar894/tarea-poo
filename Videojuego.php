<?php

require_once 'Vendible.php';

// Clase abstracta que representa un videojuego
abstract class Videojuego implements Vendible{

    public $titulo;
    public $plataforma;
    public $precio;
    public $stock;

    // Constructor de la clase base
    public function __construct($titulo, $plataforma, $precio, $stock){

        $this->titulo = $titulo;
        $this->plataforma = $plataforma;
        $this->precio = $precio;
        $this->stock = $stock;

    }

    // Método abstracto que cada clase hija debe implementar
    abstract public function obtenerInfo();

}

?>