<?php

namespace modelo\vo;

class Producto {
    private $idProducto;
    private $nombre;
    private $descripcion;
    private $stock;
    private $urlImagen;
    private $idEstadoProducto;
    private $idCategoria;

    // Getters y Setters
    public function getIdProducto()
    {
        return $this->idProducto;
    }

    public function setIdProducto($idProducto)
    {
        $this->idProducto = $idProducto;
        return $this;
    }


    public function getNombre()
    {
        return $this->nombre;
    }

    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
        return $this;
    }


    public function getDescripcion()
    {
        return $this->descripcion;
    }

    public function setDescripcion($descripcion)
    {
        $this->descripcion = $descripcion;
        return $this;
    }


    public function getStock()
    {
        return $this->stock;
    }

    public function setStock($stock)
    {
        $this->stock = $stock;
        return $this;
    }


    public function getUrlImagen()
    {
        return $this->urlImagen;
    }

    public function setUrlImagen($urlImagen)
    {
        $this->urlImagen = $urlImagen;
        return $this;
    }


    public function getIdEstadoProducto()
    {
        return $this->idEstadoProducto;
    }

    public function setIdEstadoProducto($idEstadoProducto)
    {
        $this->idEstadoProducto = $idEstadoProducto;
        return $this;
    }

    public function getIdCategoria()
    {
        return $this->idCategoria;
    }

    public function setIdCategoria($idCategoria)
    {
        $this->idCategoria = $idCategoria;
        return $this;
    }
}
