<?php 
//IMPORTS
require_once 'Rol.php';

class Usuario{
    //ATRIBUTOS
    public string $nombre;
    public string $gmail;
    public string $clave;

    //CONTRUCTOR
    public function __construct(string $nombre, string $gmail, string $clave)
    {
        $this->nombre = $nombre;
        $this->gmail = $gmail;
        $this->clave = $clave;
    }
}

