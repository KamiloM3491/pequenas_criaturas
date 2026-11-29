<?php
namespace modelo\dao;

use modelo\vo\Producto;
use PDO;

class ProductoDAO {

    protected $cnn;
    protected $tabla;

    public function __construct(&$cnn, $tabla) {
        $this->cnn = $cnn;
        $this->tabla = 'producto';
    }

    // Obtener el total de productos
    function contarProductos() {

        $sentencia = $this->cnn->prepare("
            SELECT COUNT(*) AS total
            FROM producto
        ");

        $sentencia->execute();

        $resultado = $sentencia->fetch(PDO::FETCH_ASSOC);

        return $resultado['total'];
    }

    // Obtener todos los productos
    function obtenerProductos() {

        $sentencia = $this->cnn->prepare("
            SELECT *
            FROM producto
        ");

        $sentencia->execute();

        $resultado = $sentencia->fetchAll(PDO::FETCH_ASSOC);

        return $resultado;
    }

    // Contar productos según su estado
    function contarProductosPorEstado($estado) {

        $sentencia = $this->cnn->prepare("
            SELECT COUNT(*) AS total
            FROM producto p
            INNER JOIN estadoproducto e
            ON p.idEstadoProducto = e.idEstadoProducto
            WHERE e.nombreEstado = :estado
        ");

        $sentencia->execute(array(
            'estado' => $estado
        ));

        $resultado = $sentencia->fetch(PDO::FETCH_ASSOC);

        return $resultado['total'];
    }

    // Obtener productos según su estado
    function obtenerProductosPorEstado($estado) {

        $sentencia = $this->cnn->prepare("
            SELECT p.*, e.nombreEstado, c.nombreDescripcion
            FROM producto p
            INNER JOIN estadoproducto e
            ON p.idEstadoProducto = e.idEstadoProducto
            LEFT JOIN categoria c
            ON p.idCategoria = c.idCategoria
            WHERE e.nombreEstado = :estado
        ");

        $sentencia->execute(array(
            'estado' => $estado
        ));

        $resultado = $sentencia->fetchAll(PDO::FETCH_ASSOC);

        return $resultado;
    }

    // Obtener el total de categorías
    function contarCategorias() {

        $sentencia = $this->cnn->prepare("
            SELECT COUNT(*) AS total
            FROM categoria
        ");

        $sentencia->execute();

        $resultado = $sentencia->fetch(PDO::FETCH_ASSOC);

        return $resultado['total'];
    }

    // Obtener el total de productos por categoría
    function obtenerTotalProductosPorCategoria() {

        $sentencia = $this->cnn->prepare("
            SELECT
                c.idCategoria,
                c.nombreDescripcion,
                COUNT(p.idProducto) AS totalProductos
            FROM categoria c
            LEFT JOIN producto p
            ON c.idCategoria = p.idCategoria
            GROUP BY c.idCategoria, c.nombreDescripcion
        ");

        $sentencia->execute();

        $resultado = $sentencia->fetchAll(PDO::FETCH_ASSOC);

        return $resultado;
    }

    // Obtener productos pertenecientes a una categoría
    function obtenerProductosPorCategoria($idCategoria) {

        $sentencia = $this->cnn->prepare("
            SELECT
                p.*,
                c.nombreDescripcion,
                e.nombreEstado
            FROM producto p
            LEFT JOIN categoria c
            ON p.idCategoria = c.idCategoria
            LEFT JOIN estadoproducto e
            ON p.idEstadoProducto = e.idEstadoProducto
            WHERE p.idCategoria = :idCategoria
        ");

        $sentencia->execute(array(
            'idCategoria' => $idCategoria
        ));

        $resultado = $sentencia->fetchAll(PDO::FETCH_ASSOC);

        return $resultado;
    }

    function contarProductosStockBajo() {
        $sentencia = $this->cnn->prepare("
            SELECT COUNT(*) AS total
            FROM producto p
            INNER JOIN estadoproducto e
            ON p.idEstadoProducto = e.idEstadoProducto
            WHERE e.nombreEstado = :estado
            AND p.stock BETWEEN 1 AND 10
        ");
    
        $sentencia->execute(array('estado' => 'Disponible'));
    
        $resultado = $sentencia->fetch(PDO::FETCH_ASSOC);
    
        return $resultado['total'];
    }

    function obtenerProductosStockBajo() {
        $sentencia = $this->cnn->prepare("
            SELECT p.*, e.nombreEstado
            FROM producto p
            INNER JOIN estadoproducto e
            ON p.idEstadoProducto = e.idEstadoProducto
            WHERE e.nombreEstado = :estado
            AND p.stock BETWEEN 1 AND 10
        ");
    
        $sentencia->execute(array('estado' => 'Disponible'));
    
        $resultado = $sentencia->fetchAll(PDO::FETCH_ASSOC);
    
        return $resultado;
    }

}