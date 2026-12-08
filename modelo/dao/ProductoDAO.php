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

    // OBTENER TODAS LAS CATEGORÍAS
    function obtenerCategorias()
    {
        $sentencia = $this->cnn->prepare("
            SELECT idCategoria, nombreDescripcion
            FROM categoria
            ORDER BY nombreDescripcion ASC
        ");

        $sentencia->execute();

        return $sentencia->fetchAll(PDO::FETCH_ASSOC);
    }

    // OBTENER TODOS LOS ESTADOS DE PRODUCTOS
    function obtenerEstadosProducto()
    {
        $sentencia = $this->cnn->prepare("
            SELECT idEstadoProducto, nombreEstado
            FROM estadoproducto
            ORDER BY nombreEstado ASC
        ");

        $sentencia->execute();

        return $sentencia->fetchAll(PDO::FETCH_ASSOC);
    }

    // FUNIONAAA
    // // OBTENER TODOS LOS PRODUCTOS ORDENADOS POR STOCK
    // function obtenerProductosOrdenadosPorStock()
    // {
    //     $sentencia = $this->cnn->prepare("
    //         SELECT
    //             p.*,
    //             c.nombreDescripcion AS nombreCategoria,
    //             e.nombreEstado,
    //             cp.idCosto,
    //             cp.costoMateriales,
    //             cp.tiempoProduccion,
    //             cp.costoManoObra,
    //             cp.porcentajeGanancia,
    //             cp.precioFinal
    //         FROM producto p
    //         LEFT JOIN categoria c
    //             ON p.idCategoria = c.idCategoria
    //         LEFT JOIN estadoproducto e
    //             ON p.idEstadoProducto = e.idEstadoProducto
    //         LEFT JOIN costoproduccion cp
    //             ON p.idProducto = cp.idProducto
    //         ORDER BY p.stock ASC
    //     ");

    //     $sentencia->execute();

    //     return $sentencia->fetchAll(PDO::FETCH_ASSOC);
    // }

    function obtenerProductosOrdenadosPorStock()
    {
        $sentencia = $this->cnn->prepare("
            SELECT
                p.*,
                c.nombreDescripcion AS nombreCategoria,
                e.nombreEstado,
                cp.idCosto,
                cp.costoMateriales,
                cp.tiempoProduccion,
                cp.costoManoObra,
                cp.porcentajeGanancia,
                cp.precioFinal
            FROM producto p
            LEFT JOIN categoria c
                ON p.idCategoria = c.idCategoria
            LEFT JOIN estadoproducto e
                ON p.idEstadoProducto = e.idEstadoProducto
            LEFT JOIN costoproduccion cp
                ON cp.idCosto = (
                    SELECT MAX(cp2.idCosto)
                    FROM costoproduccion cp2
                    WHERE cp2.idProducto = p.idProducto
                )
            ORDER BY p.stock ASC
        ");

        $sentencia->execute();

        return $sentencia->fetchAll(PDO::FETCH_ASSOC);
    }

    // // OBTENER MULTIMEDIA DE UN PRODUCTO
    // function obtenerMultimediaPorProducto($idProducto) {
    //     $sentencia = $this->cnn->prepare("
    //         SELECT
    //             idMultimedia,
    //             descripcion,
    //             urlVideo,
    //             idProducto
    //         FROM multimedia
    //         WHERE idProducto = :idProducto
    //         ORDER BY idMultimedia ASC
    //     ");

    //     $sentencia->execute(array(
    //         'idProducto' => $idProducto
    //     ));

    //     return $sentencia->fetchAll(PDO::FETCH_ASSOC);
    // }

    // OBTENER MULTIMEDIA DE UN PRODUCTO
    function obtenerMultimediaPorProducto($idProducto) {
        $sentencia = $this->cnn->prepare("
            SELECT
                idMultimedia,
                descripcion,
                urlImagen1,
                urlImagen2,
                urlImagen3,
                urlImagen4,
                urlVideo,
                idProducto
            FROM multimedia
            WHERE idProducto = :idProducto
            ORDER BY idMultimedia ASC
        ");

        $sentencia->execute(array(
            'idProducto' => $idProducto
        ));

        return $sentencia->fetchAll(PDO::FETCH_ASSOC);
    }

    // REGISTRAR PRODUCTO
    function insertarProducto($nombre, $descripcion, $stock, $urlImagen, $idEstadoProducto, $idCategoria)
    {
        $sentencia = $this->cnn->prepare("
            INSERT INTO producto (
                nombre,
                descripcion,
                stock,
                urlImagen,
                idEstadoProducto,
                idCategoria
            )
            VALUES (
                :nombre,
                :descripcion,
                :stock,
                :urlImagen,
                :idEstadoProducto,
                :idCategoria
            )
        ");

        $resultado = $sentencia->execute(array(
            'nombre' => $nombre,
            'descripcion' => $descripcion,
            'stock' => $stock,
            'urlImagen' => $urlImagen,
            'idEstadoProducto' => $idEstadoProducto,
            'idCategoria' => $idCategoria
        ));

        if ($resultado) {
            return $this->cnn->lastInsertId();
        }

        return false;
    }

    // ACTUALIZAR PRODUCTO
    function actualizarProducto($idProducto, $nombre, $descripcion, $stock, $urlImagen, $idEstadoProducto, $idCategoria)
    {
        $sentencia = $this->cnn->prepare("
            UPDATE producto
            SET
                nombre = :nombre,
                descripcion = :descripcion,
                stock = :stock,
                urlImagen = :urlImagen,
                idEstadoProducto = :idEstadoProducto,
                idCategoria = :idCategoria
            WHERE idProducto = :idProducto
        ");

        return $sentencia->execute(array(
            'nombre' => $nombre,
            'descripcion' => $descripcion,
            'stock' => $stock,
            'urlImagen' => $urlImagen,
            'idEstadoProducto' => $idEstadoProducto,
            'idCategoria' => $idCategoria,
            'idProducto' => $idProducto
        ));
    }

    // FUNCIONA
    // // ACTUALIZAR ESTADO DE UN PRODUCTO
    // function actualizarEstadoProducto($idProducto, $idEstadoProducto)
    // {
    //     $sentencia = $this->cnn->prepare("
    //         UPDATE producto
    //         SET idEstadoProducto = :idEstadoProducto
    //         WHERE idProducto = :idProducto
    //     ");

    //     return $sentencia->execute(array(
    //         'idEstadoProducto' => $idEstadoProducto,
    //         'idProducto' => $idProducto
    //     ));
    // }


    // ACTUALIZAR ESTADO DE UN PRODUCTO
    function actualizarEstadoProducto($idProducto, $idEstadoProducto)
    {
        // Si se va a activar el producto, determinar su estado según el stock.
        if ($idEstadoProducto == 1) {

            $sentencia = $this->cnn->prepare("
                SELECT stock
                FROM producto
                WHERE idProducto = :idProducto
            ");

            $sentencia->execute(array(
                'idProducto' => $idProducto
            ));

            $producto = $sentencia->fetch(PDO::FETCH_ASSOC);

            if (!$producto) {
                return false;
            }

            $idEstadoProducto = ($producto['stock'] > 0) ? 1 : 2;
        }

        $sentencia = $this->cnn->prepare("
            UPDATE producto
            SET idEstadoProducto = :idEstadoProducto
            WHERE idProducto = :idProducto
        ");

        return $sentencia->execute(array(
            'idEstadoProducto' => $idEstadoProducto,
            'idProducto' => $idProducto
        ));
    }


}