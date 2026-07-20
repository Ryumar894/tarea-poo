<?php

// Clase base
class Videojuego {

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

    // Metodo para mostrar informacion
    public function obtenerInfo(){

        return "Juego: {$this->titulo} | Plataforma: {$this->plataforma} | Precio: $ {$this->precio} | Stock: {$this->stock} unidades\n";

    }

    // Metodo para vender un juego
    public function vender(){

        if($this->stock > 0){

            $this->stock--;

            echo "Venta exitosa de {$this->titulo}\n";

        }else{

            echo "No hay stock de {$this->titulo}\n";

        }

    }

}

?>