<?php

abstract class miembro{

    private int $id;
    protected $nombre;
    protected $apellidos;
    protected $email;

    public function __construct($id, $nombre, $apellidos, $email){
        $this->id = $id;
        $this->nombre = $nombre;
        $this->apellidos = $apellidos;
        $this->email = $email;
    }

    public function getEmail(){
        return $email;
    }

    public function setEmail($email){
        $this->email = $email;
        return $this;
    }

    public function getId(){
        return $id;
    }

    public function setId($id){
        $this->id = $id;
        return $this;
    }

    public function getApellidos(){
        return $apellidos;
    }

    public function setApellidos($apellidos){
        $this->apellidos = $apellidos;
        return $this;
    }

    public function getNombre(){
        return $nombre;
    }

    public function setNombre($nombre){
        $this->nombre = $nombre;
        return $this;
    }

    public function __toString(){
        return $this->id . " " . $this->nombre . " " . $this->apellidos . " " . $this->$email;
    }

}

?>