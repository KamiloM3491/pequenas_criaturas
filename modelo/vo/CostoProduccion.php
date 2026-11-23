<?php

namespace modelo\vo;

class CostoProduccion {
    private $idCosto;
    private $costoMateriales;
    private $tiempoProduccion;
    private $costoManoObra;
    private $porcentajeGanancia;
    private $precioFinal;
    private $idProducto;

    // Getters y Setters
    public function getIdCosto() {
        return $this->idCosto;
    }

    public function setIdCosto($idCosto) {
        $this->idCosto = $idCosto;
    }

    public function getCostoMateriales() {
        return $this->costoMateriales;
    }

    public function setCostoMateriales($costoMateriales) {
        $this->costoMateriales = $costoMateriales;
    }

    public function getTiempoProduccion() {
        return $this->tiempoProduccion;
    }

    public function setTiempoProduccion($tiempoProduccion) {
        $this->tiempoProduccion = $tiempoProduccion;
    }

    public function getCostoManoObra() {
        return $this->costoManoObra;
    }

    public function setCostoManoObra($costoManoObra) {
        $this->costoManoObra = $costoManoObra;
    }

    public function getPorcentajeGanancia() {
        return $this->porcentajeGanancia;
    }

    public function setPorcentajeGanancia($porcentajeGanancia) {
        $this->porcentajeGanancia = $porcentajeGanancia;
    }

    public function getPrecioFinal() {
        return $this->precioFinal;
    }

    public function setPrecioFinal($precioFinal) {
        $this->precioFinal = $precioFinal;
    }

    public function getIdProducto() {
        return $this->idProducto;
    }

    public function setIdProducto($idProducto) {
        $this->idProducto = $idProducto;
    }
}

