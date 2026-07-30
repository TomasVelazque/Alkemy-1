<?php

namespace App\Models;

use Categoria;
use Producto;

require_once __DIR__ . '/Producto.php';
require_once __DIR__ . '/Categoria.php';

class ProductModel{

    public function all():array{

        //INSTANCIAS PARA LAS CATEGORIAS
        $bebidas = new Categoria('Bebidas', 'Categoria para todo tipo de bebida.');
        $golosinas = new Categoria('Golosinas', 'Categoria para todo tipo de golosinas.');

        return [
            new Producto('Coca Cola', 5, 1340.40, $bebidas),
            new Producto('Topline', 12, 700, $golosinas),
            new Producto('Pepsi', 5, 1500, $bebidas),
        ];
    }
}
