<?php 


require_once __DIR__ . "/../Models/ProductModel.php";

use App\Models\ProductModel;

class ProductosController{

    //METODO PARA TRAER TODOS LOS PRODUCTOS DEL ARREGLO
    public function index(){

        $model = new ProductModel();
        $productos = $model->all();
        return $productos;
    }
}