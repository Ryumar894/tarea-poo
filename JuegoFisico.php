<?php

require_once 'Videojuego.php';

// Clase derivada que representa un videojuego físico
class JuegoFisico extends Videojuego{

    public $ubicacion;

    public function __construct($titulo,$plataforma,$precio,$stock,$ubicacion){

        parent::__construct($titulo,$plataforma,$precio,$stock);

        $this->ubicacion = $ubicacion;

    }

    // Implementación del método abstracto
    public function obtenerInfo(){

        return "Juego: {$this->titulo}\n" .
               "Plataforma: {$this->plataforma}\n" .
               "Precio: $ {$this->precio}\n" .
               "Stock: {$this->stock}\n" .
               "Ubicación: {$this->ubicacion}\n";

    }

    // Implementación del método de la interfaz
    public function vender(){

        if($this->stock > 0){

            $this->stock--;

            echo "Venta exitosa del juego físico {$this->titulo}\n";

        }else{

            echo "No hay stock de {$this->titulo}\n";

        }

    }

    // Método exclusivo
    public function enviarSucursal(){

        echo "El juego {$this->titulo} fue enviado a otra sucursal.\n";

    }

}

?>