<?php
namespace modelo\dao;

use modelo\vo\CostoProduccion;
use PDO;

class CostoProduccionDAO {

    protected $cnn;
    protected $tabla;

    public function __construct(&$cnn, $tabla) {
        $this->cnn = $cnn;
        $this->tabla = 'costoproduccion';
    }

    // REGISTRAR COSTO DE PRODUCCIÓN
    function insertarCostoProduccion($idProducto, $tiempoProduccion, $precioFinal)
    {
        $sentencia = $this->cnn->prepare("
            INSERT INTO costoproduccion (
                costoMateriales,
                tiempoProduccion,
                costoManoObra,
                porcentajeGanancia,
                precioFinal,
                idProducto
            )
            VALUES (
                :costoMateriales,
                :tiempoProduccion,
                :costoManoObra,
                :porcentajeGanancia,
                :precioFinal,
                :idProducto
            )
        ");

        return $sentencia->execute(array(
            'costoMateriales' => null,
            'tiempoProduccion' => $tiempoProduccion,
            'costoManoObra' => null,
            'porcentajeGanancia' => null,
            'precioFinal' => $precioFinal,
            'idProducto' => $idProducto
        ));
    }

    // OBTENER EL COSTO VIGENTE DE UN PRODUCTO
    function obtenerCostoProduccionPorProducto($idProducto)
    {
        $sentencia = $this->cnn->prepare("
            SELECT
                idCosto,
                costoMateriales,
                tiempoProduccion,
                costoManoObra,
                porcentajeGanancia,
                precioFinal,
                idProducto
            FROM costoproduccion
            WHERE idProducto = :idProducto
            ORDER BY idCosto DESC
            LIMIT 1
        ");

        $sentencia->execute(array(
            'idProducto' => $idProducto
        ));

        return $sentencia->fetch(PDO::FETCH_ASSOC);
    }

    // ACTUALIZAR COSTO DE PRODUCCIÓN
    function actualizarCostoProduccion($idCosto, $costoMateriales, $tiempoProduccion, $costoManoObra, $porcentajeGanancia, $precioFinal)
    {
        $sentencia = $this->cnn->prepare("
            UPDATE costoproduccion
            SET
                costoMateriales = :costoMateriales,
                tiempoProduccion = :tiempoProduccion,
                costoManoObra = :costoManoObra,
                porcentajeGanancia = :porcentajeGanancia,
                precioFinal = :precioFinal
            WHERE idCosto = :idCosto
        ");

        return $sentencia->execute(array(
            'costoMateriales' => $costoMateriales,
            'tiempoProduccion' => $tiempoProduccion,
            'costoManoObra' => $costoManoObra,
            'porcentajeGanancia' => $porcentajeGanancia,
            'precioFinal' => $precioFinal,
            'idCosto' => $idCosto
        ));
    }

    // INSERTAR COSTO COMPLETO AL EDITAR UN PRODUCTO SIN COSTO REGISTRADO
    function insertarCostoProduccionCompleto($idProducto, $costoMateriales, $tiempoProduccion, $costoManoObra, $porcentajeGanancia, $precioFinal)
    {
        $sentencia = $this->cnn->prepare("
            INSERT INTO costoproduccion (
                costoMateriales,
                tiempoProduccion,
                costoManoObra,
                porcentajeGanancia,
                precioFinal,
                idProducto
            )
            VALUES (
                :costoMateriales,
                :tiempoProduccion,
                :costoManoObra,
                :porcentajeGanancia,
                :precioFinal,
                :idProducto
            )
        ");

        return $sentencia->execute(array(
            'costoMateriales' => $costoMateriales,
            'tiempoProduccion' => $tiempoProduccion,
            'costoManoObra' => $costoManoObra,
            'porcentajeGanancia' => $porcentajeGanancia,
            'precioFinal' => $precioFinal,
            'idProducto' => $idProducto
        ));
    }
}