<?php
namespace modelo\dao;

use modelo\vo\DetallePedido;
use PDO;

class DetallePedidoDAO {

    protected $cnn;
    protected $tabla;

    public function __construct(&$cnn, $tabla) {
        $this->cnn = $cnn;
        $this->tabla = 'detallepedido';
    }

    // ==========================================
    // PRODUCTOS VENDIDOS CON PAGO APROBADO
    // ==========================================

    // Obtener el total de unidades vendidas con pago aprobado
    function contarProductosVendidosAprobados() {

        $sentencia = $this->cnn->prepare("
            SELECT COALESCE(SUM(dp.cantidad), 0) AS total
            FROM detallepedido dp
            INNER JOIN pedido p
                ON dp.idPedido = p.idPedido
            WHERE EXISTS (
                SELECT 1
                FROM pago pa
                INNER JOIN estadopago ep
                    ON pa.idEstadoPago = ep.idEstadoPago
                WHERE pa.idPedido = p.idPedido
                AND ep.nombreEstado = 'Aprobado'
            )
        ");

        $sentencia->execute();

        $resultado = $sentencia->fetch(PDO::FETCH_ASSOC);

        return $resultado['total'];
    }

    // Obtener el detalle de productos vendidos con pago aprobado
    function obtenerProductosVendidosAprobados() {

        $sentencia = $this->cnn->prepare("
            SELECT
                pr.idProducto,
                pr.nombre,
                SUM(dp.cantidad) AS totalUnidades
            FROM detallepedido dp
            INNER JOIN pedido p
                ON dp.idPedido = p.idPedido
            INNER JOIN producto pr
                ON dp.idProducto = pr.idProducto
            WHERE EXISTS (
                SELECT 1
                FROM pago pa
                INNER JOIN estadopago ep
                    ON pa.idEstadoPago = ep.idEstadoPago
                WHERE pa.idPedido = p.idPedido
                AND ep.nombreEstado = 'Aprobado'
            )
            GROUP BY pr.idProducto, pr.nombre
            ORDER BY totalUnidades DESC
        ");

        $sentencia->execute();

        return $sentencia->fetchAll(PDO::FETCH_ASSOC);
    }


    // ==========================================
    // PRODUCTOS EN PEDIDOS CON PAGO PENDIENTE
    // ==========================================

    // Obtener el total de unidades con pago pendiente
    function contarProductosPendientesPago() {

        $sentencia = $this->cnn->prepare("
            SELECT COALESCE(SUM(dp.cantidad), 0) AS total
            FROM detallepedido dp
            INNER JOIN pedido p
                ON dp.idPedido = p.idPedido
            WHERE EXISTS (
                SELECT 1
                FROM pago pa
                INNER JOIN estadopago ep
                    ON pa.idEstadoPago = ep.idEstadoPago
                WHERE pa.idPedido = p.idPedido
                AND ep.nombreEstado = 'Pendiente'
            )
        ");

        $sentencia->execute();

        $resultado = $sentencia->fetch(PDO::FETCH_ASSOC);

        return $resultado['total'];
    }

    // Obtener el detalle de productos con pago pendiente
    function obtenerProductosPendientesPago() {

        $sentencia = $this->cnn->prepare("
            SELECT
                pr.idProducto,
                pr.nombre,
                SUM(dp.cantidad) AS totalUnidades
            FROM detallepedido dp
            INNER JOIN pedido p
                ON dp.idPedido = p.idPedido
            INNER JOIN producto pr
                ON dp.idProducto = pr.idProducto
            WHERE EXISTS (
                SELECT 1
                FROM pago pa
                INNER JOIN estadopago ep
                    ON pa.idEstadoPago = ep.idEstadoPago
                WHERE pa.idPedido = p.idPedido
                AND ep.nombreEstado = 'Pendiente'
            )
            GROUP BY pr.idProducto, pr.nombre
            ORDER BY totalUnidades DESC
        ");

        $sentencia->execute();

        return $sentencia->fetchAll(PDO::FETCH_ASSOC);
    }


    // ==========================================
    // TOTAL GENERAL DE PRODUCTOS EN PEDIDOS
    // ==========================================

    // Obtener el total de unidades de todos los pedidos
    function contarTotalProductosEnPedidos() {

        $sentencia = $this->cnn->prepare("
            SELECT COALESCE(SUM(cantidad), 0) AS total
            FROM detallepedido
        ");

        $sentencia->execute();

        $resultado = $sentencia->fetch(PDO::FETCH_ASSOC);

        return $resultado['total'];
    }

    // Obtener el detalle general de productos en pedidos
    function obtenerTotalProductosEnPedidos() {

        $sentencia = $this->cnn->prepare("
            SELECT
                pr.idProducto,
                pr.nombre,
                SUM(dp.cantidad) AS totalUnidades
            FROM detallepedido dp
            INNER JOIN producto pr
                ON dp.idProducto = pr.idProducto
            GROUP BY pr.idProducto, pr.nombre
            ORDER BY totalUnidades DESC
        ");

        $sentencia->execute();

        return $sentencia->fetchAll(PDO::FETCH_ASSOC);
    }


}