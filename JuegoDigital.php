<?php

require_once 'Videojuego.php';

// Clase derivada que representa un videojuego digital
class JuegoDigital extends Videojuego{

    public $tamanoGB;

    public function __construct($titulo,$plataforma,$precio,$stock,$tamanoGB){

        parent::__construct($titulo,$plataforma,$precio,$stock);

        $this->tamanoGB = $tamanoGB;

    }

    // Implementación del método abstracto
    public function obtenerInfo(){

        return "Juego: {$this->titulo}\n" .
               "Plataforma: {$this->plataforma}\n" .
               "Precio: $ {$this->precio}\n" .
               "Stock: {$this->stock}\n" .
               "Tamaño de descarga: {$this->tamanoGB} GB\n";

    }

    // Implementación del método de la interfaz
    public function vender(){

        if($this->stock > 0){

            $this->stock--;

            echo "Venta exitosa del juego digital {$this->titulo}\n";

        }else{

            echo "No hay licencias disponibles de {$this->titulo}\n";

        }

    }

    // Método exclusivo
    public function descargar(){

        echo "Descargando {$this->titulo}...\n";

    }

}

?>