<?php
class Producto {
    private $id;
    private $nombre;
    private $marca;
    private $modelo;
    private $precio;
    private $stock;

    public function __construct($id, $nombre, $marca, $modelo, $precio, $stock, ) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->precio = $precio;
        $this->stock = $stock;
    }



    public function __get(string $name){
        return $this->$name;
    }


    public function __set(string $name, $value): void{
        $this->$name = $value;
    }


}