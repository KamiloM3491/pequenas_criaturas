<?php
namespace modelo\dao;

use modelo\vo\Pago;
use PDO;

class PagoDAO {

    protected $cnn;
    protected $tabla;

    public function __construct(&$cnn, $tabla) {
        $this->cnn = $cnn;
        $this->tabla = 'pago';
    }

    // TOTAL DE VENTAS DEL DÍA ACTUAL
    function contarVentasDiaActual() {

        $sentencia = $this->cnn->prepare("
            SELECT COALESCE(SUM(p.valorPago), 0) AS total
            FROM pago p
            INNER JOIN estadopago e
            ON p.idEstadoPago = e.idEstadoPago
            WHERE e.nombreEstado = 'Aprobado'
            AND p.fechaPago = CURDATE()
        ");

        $sentencia->execute();

        $resultado = $sentencia->fetch(PDO::FETCH_ASSOC);

        return $resultado['total'];
    }

    // DETALLE DE VENTAS DEL DÍA ACTUAL
    function obtenerVentasDiaActual() {

        $sentencia = $this->cnn->prepare("
            SELECT p.*, e.nombreEstado
            FROM pago p
            INNER JOIN estadopago e
            ON p.idEstadoPago = e.idEstadoPago
            WHERE e.nombreEstado = 'Aprobado'
            AND p.fechaPago = CURDATE()
            ORDER BY p.idPago ASC
        ");

        $sentencia->execute();

        $resultado = $sentencia->fetchAll(PDO::FETCH_ASSOC);

        return $resultado;
    }

    // TOTAL DE VENTAS DEL MES ACTUAL
    function contarVentasMesActual() {

        $sentencia = $this->cnn->prepare("
            SELECT COALESCE(SUM(p.valorPago), 0) AS total
            FROM pago p
            INNER JOIN estadopago e
            ON p.idEstadoPago = e.idEstadoPago
            WHERE e.nombreEstado = 'Aprobado'
            AND MONTH(p.fechaPago) = MONTH(CURDATE())
            AND YEAR(p.fechaPago) = YEAR(CURDATE())
        ");

        $sentencia->execute();

        $resultado = $sentencia->fetch(PDO::FETCH_ASSOC);

        return $resultado['total'];
    }

    // DETALLE DE VENTAS DEL MES ACTUAL
    function obtenerVentasMesActual() {

        $sentencia = $this->cnn->prepare("
            SELECT p.*, e.nombreEstado
            FROM pago p
            INNER JOIN estadopago e
            ON p.idEstadoPago = e.idEstadoPago
            WHERE e.nombreEstado = 'Aprobado'
            AND MONTH(p.fechaPago) = MONTH(CURDATE())
            AND YEAR(p.fechaPago) = YEAR(CURDATE())
            ORDER BY p.fechaPago ASC
        ");

        $sentencia->execute();

        $resultado = $sentencia->fetchAll(PDO::FETCH_ASSOC);

        return $resultado;
    }

    // TOTAL DE VENTAS DEL AÑO ACTUAL
    function contarVentasAnioActual() {

        $sentencia = $this->cnn->prepare("
            SELECT COALESCE(SUM(p.valorPago), 0) AS total
            FROM pago p
            INNER JOIN estadopago e
            ON p.idEstadoPago = e.idEstadoPago
            WHERE e.nombreEstado = 'Aprobado'
            AND YEAR(p.fechaPago) = YEAR(CURDATE())
        ");

        $sentencia->execute();

        $resultado = $sentencia->fetch(PDO::FETCH_ASSOC);

        return $resultado['total'];
    }

    // DETALLE DE VENTAS DEL AÑO ACTUAL
    function obtenerVentasAnioActual() {

        $sentencia = $this->cnn->prepare("
            SELECT p.*, e.nombreEstado
            FROM pago p
            INNER JOIN estadopago e
            ON p.idEstadoPago = e.idEstadoPago
            WHERE e.nombreEstado = 'Aprobado'
            AND YEAR(p.fechaPago) = YEAR(CURDATE())
            ORDER BY p.fechaPago ASC
        ");

        $sentencia->execute();

        $resultado = $sentencia->fetchAll(PDO::FETCH_ASSOC);

        return $resultado;
    }

}