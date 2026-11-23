<?php

spl_autoload_register(function ($clase) {
    $ruta = __DIR__ . '/' . str_replace('\\', '/', $clase . '.php');
    require_once $ruta;
});