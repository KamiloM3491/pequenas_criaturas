<?php 
namespace modelo\base_datos;

use PDO;

class Conexion {
    public static function conectar() {
        // $cnn = new PDO('mysql:host=localhost;port=3306;dbname=key_certificates;charset=UTF8', 'user_keyAdmin', 'keyC2024Admin');
        // $cnn = new PDO('mysql:host=localhost;port=3306;dbname=key_certificates;charset=UTF8', 'root', '');
        $cnn = new PDO('mysql:host=localhost;port=3306;dbname=pequenas_criaturas;charset=UTF8', 'root', '');
        $cnn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $cnn;
    }
}