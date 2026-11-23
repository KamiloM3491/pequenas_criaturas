<?php

namespace control;

use modelo\dao\PrincipalDAO;
use modelo\dao\UsuarioDAO;
use PDO;

class ClienteControl
{

    private $usuarioDAO;

    public function __construct(&$cnn)
    {
        $this->usuarioDAO = new UsuarioDAO($cnn, 'usuario');
        $this->principalDAO = new PrincipalDAO($cnn, 'recursos_principal');
    }

    function principalCliente()
    {
        include RUTA_PRINCIPAL . '/vista/principalCliente.php';
    }
}
