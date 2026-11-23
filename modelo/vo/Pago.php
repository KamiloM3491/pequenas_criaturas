<?php

namespace modelo\vo;

class Pago {
    private $idPago;
    private $fechaPago;
    private $estadoPago;
    private $valorPago;
    private $metodoPago;
    private $idPedido;

    public function getIdPago()
    {
        return $this->idPago;
    }

    public function setIdPago($idPago)
    {
        $this->idPago = $idPago;
        return $this;
    }

    public function getFechaPago()
    {
        return $this->fechaPago;
    }

    public function setFechaPago($fechaPago)
    {
        $this->fechaPago = $fechaPago;
        return $this;
    }

    public function getEstadoPago()
    {
        return $this->estadoPago;
    }

    public function setEstadoPago($estadoPago)
    {
        $this->estadoPago = $estadoPago;
        return $this;
    }


    public function getValorPago()
    {
        return $this->valorPago;
    }

    public function setValorPago($valorPago)
    {
        $this->valorPago = $valorPago;
        return $this;
    }


    public function getMetodoPago()
    {
        return $this->metodoPago;
    }

    public function setMetodoPago($metodoPago)
    {
        $this->metodoPago = $metodoPago;
        return $this;
    }

    public function getIdPedido()
    {
        return $this->idPedido;
    }

    public function setIdPedido($idPedido)
    {
        $this->idPedido = $idPedido;
        return $this;
    }
}
