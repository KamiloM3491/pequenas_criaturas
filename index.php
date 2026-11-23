<?php
require_once './cargar.php';
require_once './rutas.php';

use modelo\base_datos\Conexion;

if (!isset($_SERVER['PATH_INFO'])) {
    // echo "Cliente";
    header('Location:'. PRINCIPAL_CLIENTE['url']);
    return;
}

$ruta = URL_PRINCIPAL . $_SERVER['PATH_INFO'];
$cnn = Conexion::conectar();

foreach (get_defined_constants() as $constantte) {
    if (!is_array($constantte)) {
        continue;
    }

    if ($ruta == $constantte['url']) {
        $clase = '\\control\\' . $constantte['clase'];
        $metodo = $constantte['metodo'];
        $obj = new $clase($cnn);
        $obj->$metodo();
        break;
    }
}