<?php

namespace App\Models;

class Producto{
    // PROPIEDADES
    public string $nombre_producto;
    public int $stock;
    public float $precio;
    public Categoria $categoria;

    // CREAMOS EL CONSTRUCTOR
    public function __construct(string $nombre_producto, int $stock, float $precio, Categoria $categoria)
    {
        $this->nombre_producto = $nombre_producto;
        $this->stock = $stock;
        $this->precio = $precio;
        $this->categoria = $categoria;
    }
}

