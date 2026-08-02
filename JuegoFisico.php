<?php

require_once 'Videojuego.php';

// Clase derivada que representa un videojuego físico
class JuegoFisico extends Videojuego {

    public string $ubicacion;

    public function __construct(string $titulo, string $plataforma, float $precio, int $stock, string $ubicacion) {
        parent::__construct($titulo, $plataforma, $precio, $stock);
        $this->ubicacion = $ubicacion;
    }

    public function obtenerInfo(): string {
        return "Juego: {$this->titulo}\n" .
               "Plataforma: {$this->plataforma}\n" .
               "Precio: $ {$this->precio}\n" .
               "Stock: {$this->stock}\n" .
               "Ubicación: {$this->ubicacion}\n";
    }

    public function vender(): void {
        if ($this->stock > 0) {
            $this->stock--;
            echo "Venta exitosa del juego físico {$this->titulo}\n";
        } else {
            echo "No hay stock de {$this->titulo}\n";
        }
    }

    public function enviarSucursal(): void {
        echo "El juego {$this->titulo} fue enviado a otra sucursal.\n";
    }
}

?>