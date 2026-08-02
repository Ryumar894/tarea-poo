<?php

require_once 'Vendible.php';

// Clase abstracta que representa un videojuego
abstract class Videojuego implements Vendible {

    public string $titulo;
    public string $plataforma;
    public float $precio;
    public int $stock;

    // Constructor con tipos explícitos
    public function __construct(string $titulo, string $plataforma, float $precio, int $stock) {
        $this->titulo = $titulo;
        $this->plataforma = $plataforma;
        $this->precio = $precio;
        $this->stock = $stock;
    }

    // Método abstracto que cada clase hija debe implementar
    abstract public function obtenerInfo(): string;
}

?>