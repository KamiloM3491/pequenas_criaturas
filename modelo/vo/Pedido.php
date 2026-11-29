<?php

namespace modelo\vo;

class Pedido {
    private $idPedido;
    private $fechaPedido;
    private $numeroPedido;
    private $detallePedido;
    private $totalPedido;
    private $idEstadoPedido;
    private $idUsuario;

    public function getIdPedido()
    {
        return $this->idPedido;
    }

    public function setIdPedido($idPedido)
    {
        $this->idPedido = $idPedido;
        return $this;
    }

    public function getFechaPedido()
    {
        return $this->fechaPedido;
    }

    public function setFechaPedido($fechaPedido)
    {
        $this->fechaPedido = $fechaPedido;
        return $this;
    }

    public function getNumeroPedido()
    {
        return $this->numeroPedido;
    }

    public function setNumeroPedido($numeroPedido)
    {
        $this->numeroPedido = $numeroPedido;
        return $this;
    }

    public function getDetallePedido()
    {
        return $this->detallePedido;
    }

    public function setDetallePedido($detallePedido)
    {
        $this->detallePedido = $detallePedido;
        return $this;
    }


    public function getTotalPedido()
    {
        return $this->totalPedido;
    }

    public function setTotalPedido($totalPedido)
    {
        $this->totalPedido = $totalPedido;
        return $this;
    }


    public function getIdEstadoPedido()
    {
        return $this->idEstadoPedido;
    }

    public function setIdEstadoPedido($idEstadoPedido)
    {
        $this->idEstadoPedido = $idEstadoPedido;
        return $this;
    }

    public function getIdUsuario()
    {
        return $this->idUsuario;
    }

    public function setIdUsuario($idUsuario)
    {
        $this->idUsuario = $idUsuario;
        return $this;
    }
}
