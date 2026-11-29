<?php

namespace modelo\vo;

class Categoria {
    private $idCategoria;
    private $nombreDescripcion;

    public function getIdCategoria()
    {
        return $this->idCategoria;
    }

    public function setIdCategoria($idCategoria)
    {
        $this->idCategoria = $idCategoria;
        return $this;
    }


    public function getNombreDescripcion()
    {
        return $this->nombreDescripcion;
    }

    public function setNombreDescripcion($nombreDescripcion)
    {
        $this->nombreDescripcion = $nombreDescripcion;
        return $this;
    }
}
