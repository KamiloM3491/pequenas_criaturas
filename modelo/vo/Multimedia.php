<?php

namespace modelo\vo;

class Multimedia {
    private $idMultimedia;
    private $descripcion;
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
