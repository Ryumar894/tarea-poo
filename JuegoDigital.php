<?php

require_once 'Videojuego.php';

// Clase derivada
class JuegoDigital extends Videojuego{

    public $tamanoGB;

    public function __construct($titulo,$plataforma,$precio,$stock,$tamanoGB){

        parent::__construct($titulo,$plataforma,$precio,$stock);

        $this->tamanoGB = $tamanoGB;

    }

    // Sobrescribe el metodo de la clase padre
    public function obtenerInfo(){

        return parent::obtenerInfo() .
        "Tamaño de descarga: {$this->tamanoGB} GB\n";

    }

    // Metodo exclusivo
    public function descargar(){

        echo "Descargando {$this->titulo}...\n";

    }

}

?>