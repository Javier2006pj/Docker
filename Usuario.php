<?php
class Usuario
{
    private $id;
    private $dni;
    private $apellidos;
    private $nombre;
    private $email;
    private $password;

    public function __get(string $name){
        return $this->$name;
    }


    public function __set(string $name, $value): void{
        $this->$name = $value;
    }
    public function setId($id){
        $this->id = $id;
    }


    function __construct($dni, $apellidos, $nombre, $email, $password){
        $this->id = 0;
        $this->dni = $dni;
        $this->apellidos = $apellidos;
        $this->nombre = $nombre;
        $this->email = $email;
        $this->password = $password;
    }

}
?>