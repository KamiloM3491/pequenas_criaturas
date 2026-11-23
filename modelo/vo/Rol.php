<?php

namespace modelo\vo;

class Rol {
    private $idRol;
    private $nombreRol;

    // Getters y Setters
    public function getIdRol()
    {
        return $this->idRol;
    }

    public function setIdRol($idRol)
    {
        $this->idRol = $idRol;
        return $this;
    }


    public function getNomreRol()
    {
        return $this->nombreRol;
    }

    public function setNomreRol($nombreRol)
    {
        $this->nombreRol = $nombreRol;
        return $this;
    }
}
