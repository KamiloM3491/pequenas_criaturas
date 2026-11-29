<?php

namespace modelo\vo;

class EstadoPago {
    private $idEstadoPago;
    private $nombreEstado;

    public function getIdEstadoPago()
    {
        return $this->idEstadoPago;
    }

    public function setIdEstadoPago($idEstadoPago)
    {
        $this->idEstadoPago = $idEstadoPago;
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
