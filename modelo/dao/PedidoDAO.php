<?php
namespace modelo\dao;

use modelo\vo\Pedido;
use PDO;

class PedidoDAO {

    protected $cnn;
    protected $tabla;

    public function __construct(&$cnn, $tabla) {
        $this->cnn = $cnn;
        $this->tabla = 'pedido';
    }

    // Obtener el total general de pedidos
    function contarPedidos() {

        $sentencia = $this->cnn->prepare("
            SELECT COUNT(*) AS total
            FROM pedido
        ");

        $sentencia->execute();

        $resultado = $sentencia->fetch(PDO::FETCH_ASSOC);

        return $resultado['total'];
    }

    // Obtener todos los pedidos
    function obtenerPedidos() {

        $sentencia = $this->cnn->prepare("
            SELECT p.*, e.nombreEstado
            FROM pedido p
            LEFT JOIN estadopedido e
            ON p.idEstadoPedido = e.idEstadoPedido
        ");

        $sentencia->execute();

        $resultado = $sentencia->fetchAll(PDO::FETCH_ASSOC);

        return $resultado;
    }

    // Contar pedidos según su estado
    function contarPedidosPorEstado($estado) {

        $sentencia = $this->cnn->prepare("
            SELECT COUNT(*) AS total
            FROM pedido p
            INNER JOIN estadopedido e
            ON p.idEstadoPedido = e.idEstadoPedido
            WHERE e.nombreEstado = :estado
        ");

        $sentencia->execute(array(
            'estado' => $estado
        ));

        $resultado = $sentencia->fetch(PDO::FETCH_ASSOC);

        return $resultado['total'];
    }

    // Obtener pedidos según su estado
    function obtenerPedidosPorEstado($estado) {

        $sentencia = $this->cnn->prepare("
            SELECT p.*, e.nombreEstado
            FROM pedido p
            INNER JOIN estadopedido e
            ON p.idEstadoPedido = e.idEstadoPedido
            WHERE e.nombreEstado = :estado
        ");

        $sentencia->execute(array(
            'estado' => $estado
        ));

        $resultado = $sentencia->fetchAll(PDO::FETCH_ASSOC);

        return $resultado;
    }

    // OBTENER TODOS LOS PEDIDOS RECIENTES
    function obtenerPedidosRecientes() {

        $sentencia = $this->cnn->prepare("
            SELECT
                p.*,
                CONCAT(u.nombre, ' ', u.apellido) AS nombreCliente,
                e.nombreEstado
            FROM pedido p
            INNER JOIN usuario u
            ON p.idUsuario = u.idUsuario
            LEFT JOIN estadopedido e
            ON p.idEstadoPedido = e.idEstadoPedido
            ORDER BY p.fechaPedido DESC, p.idPedido DESC
        ");

        $sentencia->execute();

        $resultado = $sentencia->fetchAll(PDO::FETCH_ASSOC);

        return $resultado;
    }


}