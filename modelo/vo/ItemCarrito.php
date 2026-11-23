<?php

namespace modelo\vo;

class ItemCarrito {
    private $idItemCarrito;
    private $cantidad;
    private $subtotal;
    private $idCarrito;
    private $idProducto;

    public function getIdItemCarrito()
    {
        return $this->idItemCarrito;
    }

    public function setIdItemCarrito($idItemCarrito)
    {
        $this->idItemCarrito = $idItemCarrito;
        return $this;
    }

    public function getCantidad()
    {
        return $this->cantidad;
    }

    public function setCantidad($cantidad)
    {
        $this->cantidad = $cantidad;
        return $this;
    }

    public function getSubtotal()
    {
        return $this->subtotal;
    }

    public function setSubtotal($subtotal)
    {
        $this->subtotal = $subtotal;
        return $this;
    }


    public function getIdCarrito()
    {
        return $this->idCarrito;
    }

    public function setIdCarrito($idCarrito)
    {
        $this->idCarrito = $idCarrito;
        return $this;
    }

    public function getIdProducto()
    {
        return $this->idProducto;
    }

    public function setIdProducto($idProducto)
    {
        $this->idProducto = $idProducto;
        return $this;
    }
}
