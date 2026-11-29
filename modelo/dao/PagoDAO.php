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

    // // TOTAL DE VENTAS DEL MES ACTUAL
    // function contarVentasMesActual($estadoPago) {

    //     $sentencia = $this->cnn->prepare("
    //         SELECT COALESCE(SUM(valorPago), 0) AS total
    //         FROM pago
    //         WHERE estadoPago = :estadoPago
    //         AND MONTH(fechaPago) = MONTH(CURDATE())
    //         AND YEAR(fechaPago) = YEAR(CURDATE())
    //     ");

    //     $sentencia->execute(array(
    //         'estadoPago' => $estadoPago
    //     ));

    //     $resultado = $sentencia->fetch(PDO::FETCH_ASSOC);

    //     return $resultado['total'];
    // }

    // // HISTORIAL DE VENTAS DEL AÑO, AGRUPADO POR DÍA
    // function obtenerHistorialVentasAnio($anio, $estadoPago) {

    //     $sentencia = $this->cnn->prepare("
    //         SELECT
    //             fechaPago,
    //             COUNT(idPago) AS cantidadPagos,
    //             SUM(valorPago) AS totalVentas
    //         FROM pago
    //         WHERE estadoPago = :estadoPago
    //         AND YEAR(fechaPago) = :anio
    //         GROUP BY fechaPago
    //         ORDER BY fechaPago ASC
    //     ");

    //     $sentencia->execute(array(
    //         'estadoPago' => $estadoPago,
    //         'anio' => $anio
    //     ));

    //     $resultado = $sentencia->fetchAll(PDO::FETCH_ASSOC);

    //     return $resultado;
    // }

    // // HISTORIAL DE PAGOS DE UN DÍA ESPECÍFICO
    // function obtenerVentasPorDia($fecha, $estadoPago) {

    //     $sentencia = $this->cnn->prepare("
    //         SELECT *
    //         FROM pago
    //         WHERE estadoPago = :estadoPago
    //         AND fechaPago = :fecha
    //         ORDER BY idPago ASC
    //     ");

    //     $sentencia->execute(array(
    //         'estadoPago' => $estadoPago,
    //         'fecha' => $fecha
    //     ));

    //     $resultado = $sentencia->fetchAll(PDO::FETCH_ASSOC);

    //     return $resultado;
    // }

    // // // TOTAL DE VENTAS DEL MES ACTUAL
    // // function contarVentasMesActual($estadoPago) {

    // //     $sentencia = $this->cnn->prepare("
    // //         SELECT COALESCE(SUM(p.valorPago), 0) AS total
    // //         FROM pago p
    // //         INNER JOIN estadopago e
    // //         ON p.idEstadoPago = e.idEstadoPago
    // //         WHERE e.nombreEstado = :estadoPago
    // //         AND MONTH(p.fechaPago) = MONTH(CURDATE())
    // //         AND YEAR(p.fechaPago) = YEAR(CURDATE())
    // //     ");

    // //     $sentencia->execute(array(
    // //         'estadoPago' => $estadoPago
    // //     ));

    // //     $resultado = $sentencia->fetch(PDO::FETCH_ASSOC);

    // //     return $resultado['total'];
    // // }

    // // // HISTORIAL DE VENTAS DEL AÑO, AGRUPADO POR DÍA
    // // function obtenerHistorialVentasAnio($anio, $estadoPago) {

    // //     $sentencia = $this->cnn->prepare("
    // //         SELECT
    // //             p.fechaPago,
    // //             COUNT(p.idPago) AS cantidadPagos,
    // //             SUM(p.valorPago) AS totalVentas
    // //         FROM pago p
    // //         INNER JOIN estadopago e
    // //         ON p.idEstadoPago = e.idEstadoPago
    // //         WHERE e.nombreEstado = :estadoPago
    // //         AND YEAR(p.fechaPago) = :anio
    // //         GROUP BY p.fechaPago
    // //         ORDER BY p.fechaPago ASC
    // //     ");

    // //     $sentencia->execute(array(
    // //         'estadoPago' => $estadoPago,
    // //         'anio' => $anio
    // //     ));

    // //     $resultado = $sentencia->fetchAll(PDO::FETCH_ASSOC);

    // //     return $resultado;
    // // }

    // // // HISTORIAL DE PAGOS DE UN DÍA ESPECÍFICO
    // // function obtenerVentasPorDia($fecha, $estadoPago) {

    // //     $sentencia = $this->cnn->prepare("
    // //         SELECT
    // //             p.*,
    // //             e.nombreEstado
    // //         FROM pago p
    // //         INNER JOIN estadopago e
    // //         ON p.idEstadoPago = e.idEstadoPago
    // //         WHERE e.nombreEstado = :estadoPago
    // //         AND p.fechaPago = :fecha
    // //         ORDER BY p.idPago ASC
    // //     ");

    // //     $sentencia->execute(array(
    // //         'estadoPago' => $estadoPago,
    // //         'fecha' => $fecha
    // //     ));

    // //     $resultado = $sentencia->fetchAll(PDO::FETCH_ASSOC);

    // //     return $resultado;
    // // }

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