<?php
namespace modelo\dao;

use modelo\vo\Multimedia;
use PDO;

class MultimediaDAO {
    
    protected $cnn;
    protected $tabla;

    public function __construct(&$cnn, $tabla) {
        $this->cnn = $cnn;
        $this->tabla = 'multimedia';
    }

    // REGISTRAR MULTIMEDIA DEL PRODUCTO
    function insertarMultimedia(
        $urlImagen1,
        $urlImagen2,
        $urlImagen3,
        $urlImagen4,
        $urlVideo,
        $idProducto
    ) {
        $sentencia = $this->cnn->prepare("
            INSERT INTO multimedia (
                urlImagen1,
                urlImagen2,
                urlImagen3,
                urlImagen4,
                urlVideo,
                idProducto
            )
            VALUES (
                :urlImagen1,
                :urlImagen2,
                :urlImagen3,
                :urlImagen4,
                :urlVideo,
                :idProducto
            )
        ");

        return $sentencia->execute(array(
            'urlImagen1' => $urlImagen1,
            'urlImagen2' => $urlImagen2,
            'urlImagen3' => $urlImagen3,
            'urlImagen4' => $urlImagen4,
            'urlVideo' => $urlVideo,
            'idProducto' => $idProducto
        ));
    }

    // ACTUALIZAR MULTIMEDIA DEL PRODUCTO
    function actualizarMultimedia(
        $idMultimedia,
        $descripcion,
        $urlImagen1,
        $urlImagen2,
        $urlImagen3,
        $urlImagen4,
        $urlVideo
    ) {
        $sentencia = $this->cnn->prepare("
            UPDATE multimedia
            SET
                descripcion = :descripcion,
                urlImagen1 = :urlImagen1,
                urlImagen2 = :urlImagen2,
                urlImagen3 = :urlImagen3,
                urlImagen4 = :urlImagen4,
                urlVideo = :urlVideo
            WHERE idMultimedia = :idMultimedia
        ");

        return $sentencia->execute(array(
            'descripcion' => $descripcion,
            'urlImagen1' => $urlImagen1,
            'urlImagen2' => $urlImagen2,
            'urlImagen3' => $urlImagen3,
            'urlImagen4' => $urlImagen4,
            'urlVideo' => $urlVideo,
            'idMultimedia' => $idMultimedia
        ));
    }

    // REGISTRAR MULTIMEDIA CON DESCRIPCIÓN
    function insertarMultimediaCompleta(
        $descripcion,
        $urlImagen1,
        $urlImagen2,
        $urlImagen3,
        $urlImagen4,
        $urlVideo,
        $idProducto
    ) {
        $sentencia = $this->cnn->prepare("
            INSERT INTO multimedia (
                descripcion,
                urlImagen1,
                urlImagen2,
                urlImagen3,
                urlImagen4,
                urlVideo,
                idProducto
            )
            VALUES (
                :descripcion,
                :urlImagen1,
                :urlImagen2,
                :urlImagen3,
                :urlImagen4,
                :urlVideo,
                :idProducto
            )
        ");

        return $sentencia->execute(array(
            'descripcion' => $descripcion,
            'urlImagen1' => $urlImagen1,
            'urlImagen2' => $urlImagen2,
            'urlImagen3' => $urlImagen3,
            'urlImagen4' => $urlImagen4,
            'urlVideo' => $urlVideo,
            'idProducto' => $idProducto
        ));
    }
}