<?php

namespace modelo\vo;

class EstadoProducto {
    private $idEstadoProducto;
    private $nombreEstado;

    public function getIdEstadoProducto()
    {
        return $this->idEstadoProducto;
    }

    public function setIdEstadoProducto($idEstadoProducto)
    {
        $this->idEstadoProducto = $idEstadoProducto;
        return $this;
    }


    public function getNombreEstado()
    {
        return $this->nombreEstado;
    }

    public function setNombreEstado($nombreEstado)
    {
        $this->nombreEstado = $nombreEstado;
        return $this;
    }
}
