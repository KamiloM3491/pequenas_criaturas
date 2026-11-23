<?php
namespace control;

use PDO;

abstract class Sesion {

    /**
     *
     * @var PDO
     */
    protected $cnn;

    public function __construct(&$cnn) {
        $this->cnn = $cnn;
        session_start();
    }

    public function validarSesion() {
        if (!isset($_SESSION['usuario'])) {
            header('Location:' . VISTA_INICIAR_SESION['url']);
            exit();
        }
    }

}