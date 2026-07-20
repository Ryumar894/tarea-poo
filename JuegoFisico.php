<?php

require_once 'Videojuego.php';

// Clase derivada que hereda de Videojuego
class JuegoFisico extends Videojuego{

    public $ubicacion;

    // Constructor de la clase hija
    public function __construct($titulo,$plataforma,$precio,$stock,$ubicacion){

        // Reutiliza el constructor de la clase padre
        parent::__construct($titulo,$plataforma,$precio,$stock);

        $this->ubicacion = $ubicacion;

    }

    // Sobrescribe el metodo obtenerInfo
    public function obtenerInfo(){

        return parent::obtenerInfo() .
        "Ubicacion en tienda: {$this->ubicacion}\n";

    }

    // Metodo exclusivo
    public function enviarSucursal(){

        echo "El juego {$this->titulo} fue enviado a otra sucursal.\n";

    }

}

?>