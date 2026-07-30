<?php
namespace App\Models;

//CLASE
class Categoria{

    // PROPIEDADES
    public string $nombre_categoria; 
    public string $descripcion_categoria;
    
    // CONSTRUCTOR
    public function __construct(string $nombre_categoria, string $descripcion_categoria)
    {
        $this->nombre_categoria = $nombre_categoria;
        $this->descripcion_categoria = $descripcion_categoria;
    }
}