<?php 
namespace App\Controllers;

use App\Models\ProductModel;

class ProductosController{

    // METODO PARA TRAER TODOS LOS PRODUCTOS DEL ARREGLO 
    public function index(){

        // INSTANCIAMOS EL MODELO
        $model = new ProductModel();
        // OBTENEMOS EL ARREGLO CON TODOS LOS PRODUCTOS
        $productos = $model->all();
        // RETORNAMOS EL ARREGLO
        return $productos;
    }
}