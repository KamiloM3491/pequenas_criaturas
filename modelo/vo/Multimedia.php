<?php

namespace modelo\vo;

class Multimedia {
    private $idMultimedia;
    private $descripcion;
    private $urlImagen1;
    private $urlImagen2;
    private $urlImagen3;
    private $urlImagen4;
    private $urlVideo;
    private $idProducto;

    // Getters y Setters
    public function getIdMultimedia()
    {
        return $this->idMultimedia;
    }

    public function setIdMultimedia($idMultimedia)
    {
        $this->idMultimedia = $idMultimedia;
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

    public function getUrlImagen1()
    {
        return $this->urlImagen1;
    }

    public function setUrlImagen1($urlImagen1)
    {
        $this->urlImagen1 = $urlImagen1;
        return $this;
    }

    public function getUrlImagen2()
    {
        return $this->urlImagen2;
    }

    public function setUrlImagen2($urlImagen2)
    {
        $this->urlImagen2 = $urlImagen2;
        return $this;
    }

    public function setUrlImagen1($urlImagen1)
    {
        $this->urlImagen1 = $urlImagen1;
        return $this;
    }

    public function getUrlImagen3()
    {
        return $this->urlImagen3;
    }

    public function setUrlImagen3($urlImagen3)
    {
        $this->urlImagen3 = $urlImagen3;
        return $this;
    }

    public function getUrlImagen4()
    {
        return $this->urlImagen4;
    }

    public function setUrlImagen4($urlImagen4)
    {
        $this->urlImagen4 = $urlImagen4;
        return $this;
    }


    public function getUrlVideo()
    {
        return $this->urlVideo;
    }

    public function setUrlVideo($urlVideo)
    {
        $this->urlVideo = $urlVideo;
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
