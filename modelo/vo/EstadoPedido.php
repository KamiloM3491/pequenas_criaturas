<?php

namespace modelo\vo;

class EstadoPedido {
    private $idEstadoPedido;
    private $nombreEstado;

    public function getIdEstadoPedido()
    {
        return $this->idEstadoPedido;
    }

    public function setIdEstadoPedido($idEstadoPedido)
    {
        $this->idEstadoPedido = $idEstadoPedido;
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
