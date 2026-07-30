<?php
namespace App\Models;

//CLASE
class Carrito{
    //PROPIEDADES
    public array $items;

    //CONSTRUCTOR 
    public function __construct()
    {
        $this->items = [];
    }

    // METODO PARA OBTENER LOS PRODCUTOS AGREGADOS AL CARRITO
    public function obtenerProductos(): array 
    {
        return $this->items;
    }

    // METODO PARA AGREGAR PRODUCTOS AL CARRITO
    public function agregarProducto(Producto $producto): void 
    {
        $this->items[] = $producto;
    }
}