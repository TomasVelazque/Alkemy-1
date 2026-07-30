<?php

namespace App\Models;


//CLASE
class ProductModel{

    //FUNCION QUE OBTIENE TODO EL LISTADO DE LOS OBJETOS
    public function all():array{

        //INSTANCIAS PARA LAS CATEGORIAS
        $bebidas = new Categoria('Bebidas', 'Categoria para todo tipo de bebida.');
        $golosinas = new Categoria('Golosinas', 'Categoria para todo tipo de golosinas.');

        //RETORNAMOS EL ARREGLO CON LOS PRODUCTOS INSTANCIADOS
        return [
            new Producto('Coca Cola', 5, 1340.40, $bebidas),
            new Producto('Topline', 12, 700, $golosinas),
            new Producto('Pepsi', 5, 1500, $bebidas),
        ];
    }
}
